<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Book;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * The customer journey: browse → cart → sign in at checkout → order → track.
 * Uses the books seeded by the migrations (ids 30–39).
 */
class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    private function customer(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Juan Dela Cruz',
            'username' => 'juan',
            'phone' => '09171234567',
            'email' => 'juan@example.com',
            'password' => Hash::make('secret123'),
        ], $attributes));
    }

    private function actingAsCustomer(User $user): static
    {
        return $this->withSession(['loginId' => $user->id, 'name' => $user->name, 'role' => $user->role ?? 'user']);
    }

    private function checkoutPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@example.com',
            'phone' => '09171234567',
            'address' => '12 Mabini St., Brgy. Malate',
            'city' => 'Manila',
            'province' => 'Metro Manila',
            'zip_code' => '1004',
            'payment_method' => 'cod',
            'save_address' => '1',
        ], $overrides);
    }

    /* ------------------------------------------------------------------ */
    /* Browsing                                                           */
    /* ------------------------------------------------------------------ */

    public function test_guests_can_browse_the_store(): void
    {
        $this->get('/')->assertOk()->assertSee('Featured books')->assertSee('Best sellers')
            ->assertSee('New arrivals')->assertSee('Popular authors')->assertSee('Subscribe');
        $this->get('/books')->assertOk()->assertSee('Professional JavaScript for Web Developers');
        $this->get('/books/30')->assertOk()->assertSee('978-1-1180-2669-4')->assertSee('Add to cart')->assertSee('Table of contents');
        $this->get('/publishers')->assertOk()->assertSee('Wrox');
        $this->get('/books/99999')->assertNotFound();
    }

    public function test_catalog_search_filters_and_sorting(): void
    {
        // ISBN without hyphens, author, keyword
        $this->get('/books?q=9781118026694')->assertOk()->assertSee('Professional JavaScript')->assertDontSee('Beautiful JavaScript');
        $this->get('/books?q=Albahari')->assertOk()->assertSee('C# 6.0 in a Nutshell');

        $this->get('/books?condition=brand-new')->assertOk()->assertSee('Android Studio')->assertDontSee('Programmable Logic Controllers');
        $this->get('/books?condition=like-new')->assertOk()->assertSee('Learning Web App Development')->assertDontSee('Beautiful JavaScript');
        $this->get('/books?type=SH')->assertOk()->assertSee('Beautiful JavaScript')->assertDontSee('Android Studio');
        $this->get('/books?publisher=Apress')->assertOk()->assertSee('C++ 14 Quick Syntax')->assertDontSee('Professional ASP.NET 4');
        $this->get('/books?min_price=1400')->assertOk()->assertSee('Android Studio')->assertDontSee('Beautiful JavaScript');
        $this->get('/books?year=2012')->assertOk()->assertSee('Professional JavaScript')->assertDontSee('Android Studio');
        $this->get('/books?on_sale=1')->assertOk()->assertSee('Professional JavaScript')->assertDontSee('Doing Good By Doing Good');

        $books = $this->get('/books?sort=price_asc')->viewData('books');
        $this->assertSame(700.0, $books->first()->price);

        Review::create(['book_id' => 32, 'users_id' => $this->customer()->id, 'rating' => 5, 'comment' => 'Wonderful read.']);
        $this->assertSame(32, $this->get('/books?sort=rating')->viewData('books')->first()->id);
        $this->get('/books?rating=4')->assertOk()->assertSee('Doing Good By Doing Good')->assertDontSee('Android Studio');

        $this->get('/books?q=zzzznotabook')->assertOk()->assertSee('No books match your search');
    }

    /* ------------------------------------------------------------------ */
    /* Cart                                                               */
    /* ------------------------------------------------------------------ */

    public function test_guest_cart_add_update_remove_and_totals(): void
    {
        $this->postJson('/cart', ['book_id' => 30, 'qty' => 1])->assertOk()->assertJsonPath('cart.count', 1);
        $this->postJson('/cart', ['book_id' => 30, 'qty' => 2])->assertOk()->assertJsonPath('qty', 3);
        $this->postJson('/cart', ['book_id' => 34])->assertOk();

        $summary = $this->getJson('/cart/summary')->assertOk()->json();
        $this->assertSame(4, $summary['count']);
        // 3 × 1200 + 700 = 4300 → free shipping; discounts 3 × 250 + 250 = 1000
        $this->assertEquals(4300, $summary['totals']['merchandise']);
        $this->assertEquals(1000, $summary['totals']['discount']);
        $this->assertEquals(0, $summary['totals']['shipping']);
        $this->assertEquals(4300, $summary['totals']['total']);

        $this->patchJson('/cart/30', ['qty' => 1])->assertOk()->assertJsonPath('cart.count', 2);
        $this->deleteJson('/cart/34')->assertOk()->assertJsonPath('cart.count', 1);

        $totals = $this->getJson('/cart/summary')->json('totals');
        $this->assertEquals(120, $totals['shipping'], 'Orders under the threshold pay the flat fee');
        $this->assertEquals(1320, $totals['total']);

        $this->get('/cart')->assertOk()->assertSee('Professional JavaScript')->assertSee('Proceed to checkout');
    }

    public function test_cart_quantity_is_capped_by_stock(): void
    {
        // Book 33 has a single copy.
        $this->postJson('/cart', ['book_id' => 33, 'qty' => 5])->assertOk()->assertJsonPath('qty', 1);
        $this->postJson('/cart', ['book_id' => 33])->assertStatus(422);

        Book::where('id', 32)->update(['stock' => 0]);
        $this->postJson('/cart', ['book_id' => 32])->assertStatus(422)->assertJsonPath('ok', false);
    }

    /* ------------------------------------------------------------------ */
    /* Sign-in gate at checkout                                           */
    /* ------------------------------------------------------------------ */

    public function test_checkout_requires_an_account_and_keeps_the_cart(): void
    {
        $this->postJson('/cart', ['book_id' => 36, 'qty' => 2])->assertOk();

        $this->get('/checkout')->assertRedirect('/login');
        $this->getJson('/checkout')->assertStatus(401)->assertJsonPath('login_required', true);
        $this->post('/checkout', $this->checkoutPayload())->assertRedirect('/login');
        $this->assertSame(0, Order::count());

        // Register from the modal (JSON) and land on checkout with the cart intact.
        $this->postJson('/register', [
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'phone' => '09181234567',
            'password' => 'bookworm42',
            'password_confirmation' => 'bookworm42',
            'terms' => '1',
            'redirect_to' => url('/checkout'),
        ])->assertOk()->assertJsonPath('redirect', url('/checkout'));

        $user = User::where('email', 'maria@example.com')->firstOrFail();
        $this->assertSame('user', $user->fresh()->role ?? 'user');
        $this->assertSame(2, (int) Cart::where('users_id', $user->id)->where('book_id', 36)->sum('qty'));

        $this->get('/checkout')->assertOk()->assertSee('C# 6.0 in a Nutshell')->assertSee('Place order');
    }

    public function test_registration_validation(): void
    {
        $this->customer();

        $this->postJson('/register', [
            'name' => 'X', 'email' => 'juan@example.com', 'phone' => 'abc',
            'password' => 'short', 'password_confirmation' => 'different',
        ])->assertStatus(422)->assertJsonValidationErrors(['name', 'email', 'phone', 'password', 'terms']);
    }

    public function test_login_merges_guest_cart_with_saved_cart(): void
    {
        $user = $this->customer();
        Cart::create(['users_id' => $user->id, 'book_id' => 37, 'qty' => 1]);

        $this->postJson('/cart', ['book_id' => 37, 'qty' => 2])->assertOk();
        $this->postJson('/cart', ['book_id' => 31])->assertOk();

        $this->postJson('/login', ['email' => 'juan@example.com', 'password' => 'secret123', 'remember' => '1'])
            ->assertOk()->assertJsonStructure(['redirect'])->assertCookie(\Illuminate\Support\Facades\Auth::guard()->getRecallerName());

        $this->assertSame(3, (int) Cart::where('users_id', $user->id)->where('book_id', 37)->sum('qty'));
        $this->assertSame(1, (int) Cart::where('users_id', $user->id)->where('book_id', 31)->sum('qty'));
        $this->getJson('/cart/summary')->assertJsonPath('count', 4);
    }

    public function test_login_rejects_wrong_password_and_accepts_legacy_username(): void
    {
        $this->customer();

        $this->postJson('/login', ['email' => 'juan@example.com', 'password' => 'nope'])
            ->assertStatus(422)->assertJsonValidationErrors('email');

        $this->postJson('/login', ['email' => 'juan', 'password' => 'secret123'])->assertOk();
    }

    /* ------------------------------------------------------------------ */
    /* Placing orders                                                     */
    /* ------------------------------------------------------------------ */

    public function test_customer_places_an_order(): void
    {
        $user = $this->customer();
        Cart::create(['users_id' => $user->id, 'book_id' => 30, 'qty' => 2]);
        Cart::create(['users_id' => $user->id, 'book_id' => 35, 'qty' => 1]);

        $response = $this->actingAsCustomer($user)->post('/checkout', $this->checkoutPayload(['notes' => 'Call before delivery']));

        $order = Order::with('items')->firstOrFail();
        $response->assertRedirect(route('checkout.confirmation', $order->id));

        // 2 × 1200 + 800 = 3200 (free shipping); savings 2 × 250
        $this->assertEquals(3200, $order->total_order);
        $this->assertEquals(3700, $order->subtotal);
        $this->assertEquals(500, $order->discount);
        $this->assertEquals(0, $order->shipping_fee);
        $this->assertSame(3, $order->item_qty);
        $this->assertSame('pending', $order->status_key);
        $this->assertCount(2, $order->items);
        $this->assertSame('Used', $order->items->firstWhere('book_id', 35)->condition);

        $this->assertSame(10, Book::find(30)->stock);
        $this->assertSame(0, Book::find(35)->stock);
        $this->assertSame(0, Cart::where('users_id', $user->id)->count(), 'Cart is emptied after ordering');
        $this->assertSame(1, Address::where('users_id', $user->id)->where('is_default', true)->count());

        $this->actingAsCustomer($user)->get(route('checkout.confirmation', $order->id))->assertOk()->assertSee($order->number);
        $this->actingAsCustomer($user)->get('/account/orders')->assertOk()->assertSee($order->number);
        $this->actingAsCustomer($user)->get('/account/orders/' . $order->id)->assertOk()->assertSee('Order placed');
    }

    public function test_order_is_refused_when_stock_ran_out_and_disabled_payments_are_rejected(): void
    {
        $user = $this->customer();
        Cart::create(['users_id' => $user->id, 'book_id' => 33, 'qty' => 1]);

        $this->actingAsCustomer($user)->post('/checkout', $this->checkoutPayload(['payment_method' => 'gcash']))
            ->assertSessionHasErrors('payment_method');

        Book::where('id', 33)->update(['stock' => 0]);
        $this->actingAsCustomer($user)->post('/checkout', $this->checkoutPayload())->assertSessionHasErrors('cart');

        $this->actingAsCustomer($user)->post('/checkout', $this->checkoutPayload(['zip_code' => '12']))
            ->assertSessionHasErrors('zip_code');

        $this->assertSame(0, Order::count());
    }

    public function test_small_orders_pay_shipping(): void
    {
        $user = $this->customer();
        Cart::create(['users_id' => $user->id, 'book_id' => 34, 'qty' => 1]);

        $this->actingAsCustomer($user)->post('/checkout', $this->checkoutPayload());

        $order = Order::firstOrFail();
        $this->assertEquals(120, $order->shipping_fee);
        $this->assertEquals(820, $order->total_order);
    }

    /* ------------------------------------------------------------------ */
    /* Account dashboard                                                  */
    /* ------------------------------------------------------------------ */

    public function test_customer_can_cancel_a_pending_order_and_stock_returns(): void
    {
        $user = $this->customer();
        Cart::create(['users_id' => $user->id, 'book_id' => 37, 'qty' => 2]);
        $this->actingAsCustomer($user)->post('/checkout', $this->checkoutPayload());
        $order = Order::firstOrFail();
        $this->assertSame(3, Book::find(37)->stock);

        $this->actingAsCustomer($user)->post("/account/orders/{$order->id}/cancel")->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status_key);
        $this->assertSame(5, Book::find(37)->stock);

        // Others cannot see it.
        $other = $this->customer(['email' => 'other@example.com', 'username' => 'other']);
        $this->actingAsCustomer($other)->get("/account/orders/{$order->id}")->assertNotFound();
        $this->actingAsCustomer($other)->get(route('checkout.confirmation', $order->id))->assertNotFound();
    }

    public function test_profile_password_and_addresses(): void
    {
        $user = $this->customer();

        $this->actingAsCustomer($user)->get('/account')->assertOk()->assertSee('Hello, Juan!');
        $this->actingAsCustomer($user)->put('/account/profile', ['name' => 'Juan P. Dela Cruz', 'email' => 'juanp@example.com', 'phone' => '09170000000'])
            ->assertSessionHas('success');
        $this->assertSame('juanp@example.com', $user->fresh()->email);

        $this->actingAsCustomer($user)->put('/account/password', ['current_password' => 'wrong', 'password' => 'newpass99', 'password_confirmation' => 'newpass99'])
            ->assertSessionHasErrors('current_password');
        $this->actingAsCustomer($user)->put('/account/password', ['current_password' => 'secret123', 'password' => 'newpass99', 'password_confirmation' => 'newpass99'])
            ->assertSessionHas('success');
        $this->assertTrue(Hash::check('newpass99', $user->fresh()->password));

        $address = ['label' => 'Office', 'recipient_name' => 'Juan', 'phone' => '09170000000', 'address_line' => '5 Ayala Ave', 'city' => 'Makati', 'province' => 'Metro Manila', 'postal_code' => '1226'];
        $this->actingAsCustomer($user)->post('/account/addresses', $address)->assertSessionHas('success');
        $this->actingAsCustomer($user)->post('/account/addresses', array_merge($address, ['label' => 'Home', 'is_default' => '1']));
        $this->assertSame('Home', Address::where('users_id', $user->id)->where('is_default', true)->value('label'));
        $this->actingAsCustomer($user)->get('/account/addresses')->assertOk()->assertSee('Office');
    }

    /* ------------------------------------------------------------------ */
    /* Reviews, sellers and admins                                        */
    /* ------------------------------------------------------------------ */

    public function test_signed_in_customers_can_review_once_per_book(): void
    {
        $user = $this->customer();

        $this->post('/books/30/reviews', ['rating' => 5, 'comment' => 'Great book, very thorough.'])->assertRedirect('/login');

        $this->actingAsCustomer($user)->post('/books/30/reviews', ['rating' => 5, 'comment' => 'Great book, very thorough.']);
        $this->actingAsCustomer($user)->post('/books/30/reviews', ['rating' => 4, 'comment' => 'Still great on a second read.']);

        $this->assertSame(1, Review::where('book_id', 30)->count());
        $this->assertSame(4, Review::where('book_id', 30)->value('rating'));
        $this->get('/books/30')->assertSee('Still great on a second read.');
    }

    public function test_sellers_manage_only_their_own_listings(): void
    {
        $seller = $this->customer();

        $this->actingAsCustomer($seller)->get('/homepage/addbook')->assertOk();
        $this->actingAsCustomer($seller)->get('/homepage/editbook/30')->assertForbidden();
        $this->actingAsCustomer($seller)->delete('/deleteBook/30')->assertForbidden();
        $this->assertNotNull(Book::find(30));
    }

    public function test_only_admins_manage_orders(): void
    {
        $user = $this->customer();
        Cart::create(['users_id' => $user->id, 'book_id' => 31, 'qty' => 1]);
        $this->actingAsCustomer($user)->post('/checkout', $this->checkoutPayload());
        $order = Order::firstOrFail();

        $this->actingAsCustomer($user)->get('/homepage/orders')->assertForbidden();
        $this->actingAsCustomer($user)->post("/homepage/order_status/shipped/{$order->id}")->assertForbidden();

        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAsCustomer($admin)->get('/homepage/orders')->assertOk()->assertSee($order->number);
        $this->actingAsCustomer($admin)->post("/homepage/order_status/shipped/{$order->id}")->assertSessionHas('success');
        $this->assertSame('shipped', $order->fresh()->status_key);

        $this->actingAsCustomer($admin)->post("/homepage/order_status/hacked/{$order->id}")->assertStatus(422);
        $this->actingAsCustomer($user)->post("/account/orders/{$order->id}/cancel")->assertSessionHas('fail');
    }

    /* ------------------------------------------------------------------ */
    /* Original URLs                                                      */
    /* ------------------------------------------------------------------ */

    public function test_original_urls_still_work(): void
    {
        $this->get('/interface/books')->assertRedirect('/books');
        $this->get('/homepage/bookDetails/31')->assertRedirect('/books/31');
        $this->get('/homepage/bookPub/Wrox')->assertRedirect('/books?publisher=Wrox');
        $this->get('/form/login')->assertRedirect('/login');
        $this->post('/searchProduct', ['search' => 'android'])->assertRedirect('/books?q=android');
    }

    public function test_newsletter_and_contact(): void
    {
        $this->postJson('/newsletter', ['email' => 'Reader@Example.com'])->assertOk();
        $this->postJson('/newsletter', ['email' => 'reader@example.com'])->assertOk()->assertJsonFragment(['message' => 'You are already on our list. Thanks for being a reader!']);
        $this->assertDatabaseCount('newsletter_subscribers', 1);

        $this->post('/contact', ['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Do you have Clean Code?'])->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', ['email' => 'ana@example.com']);
    }
}
