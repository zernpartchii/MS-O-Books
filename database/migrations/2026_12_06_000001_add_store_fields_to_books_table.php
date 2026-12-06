<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the catalogue fields a storefront needs (category, discount, stock,
 * physical condition, bibliographic details). Every column is additive and
 * nullable or defaulted, so existing rows and the stored procedures keep working.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('category')->nullable()->after('author');
            $table->decimal('original_price', 10, 2)->nullable()->after('price');
            $table->unsignedInteger('stock')->default(10)->after('original_price');
            $table->string('book_condition')->nullable()->after('bookType');
            $table->text('condition_notes')->nullable()->after('book_condition');
            $table->unsignedInteger('pages')->nullable();
            $table->string('language')->default('English');
            $table->string('format')->default('Paperback');
            $table->string('edition')->nullable();
            $table->unsignedSmallInteger('published_year')->nullable();
            $table->text('table_of_contents')->nullable();
            $table->text('gallery')->nullable();
            $table->boolean('is_featured')->default(false);
        });

        // Catalogue details for the books seeded by the original migration.
        $seed = [
            30 => ['category' => 'Web Development', 'original_price' => 1450, 'stock' => 12, 'edition' => '3rd Edition', 'published_year' => 2012, 'pages' => 960, 'is_featured' => true,
                'table_of_contents' => "What Is JavaScript?\nJavaScript in HTML\nLanguage Basics\nVariables, Scope, and Memory\nReference Types\nObject-Oriented Programming\nFunction Expressions\nThe Browser Object Model\nThe Document Object Model\nEvents\nScripting Forms\nAjax and Comet\nJSON\nAdvanced Techniques"],
            31 => ['category' => 'Web Development', 'stock' => 8, 'edition' => '1st Edition', 'published_year' => 2010, 'format' => 'Paperback'],
            32 => ['category' => 'Business', 'stock' => 6, 'published_year' => 2014],
            33 => ['category' => 'Engineering', 'stock' => 1, 'book_condition' => 'Good', 'published_year' => 2015,
                'condition_notes' => 'Light shelf wear on the cover corners. Pages are clean with no highlighting; binding is tight.'],
            34 => ['category' => 'Web Development', 'original_price' => 950, 'stock' => 1, 'book_condition' => 'Like New', 'published_year' => 2014, 'is_featured' => true,
                'condition_notes' => 'Read once. No markings, creases, or stains. Looks almost new.'],
            35 => ['category' => 'Web Development', 'stock' => 1, 'book_condition' => 'Used', 'published_year' => 2015, 'pages' => 172,
                'condition_notes' => 'Some pencil notes in the first two chapters and a crease on the back cover. Fully readable.'],
            36 => ['category' => 'Programming Languages', 'original_price' => 1600, 'stock' => 9, 'edition' => '6th Edition', 'published_year' => 2015, 'pages' => 1136, 'is_featured' => true],
            37 => ['category' => 'Mobile Development', 'stock' => 5, 'published_year' => 2015],
            38 => ['category' => 'Programming Languages', 'stock' => 1, 'book_condition' => 'Like New', 'edition' => '2nd Edition', 'published_year' => 2016,
                'condition_notes' => 'Excellent copy. Clean pages and a crisp spine.'],
            39 => ['category' => 'Mobile Development', 'original_price' => 1300, 'stock' => 7, 'published_year' => 2016],
        ];

        foreach ($seed as $id => $values) {
            DB::table('books')->where('id', $id)->update($values);
        }

        // Anything else (books added by users) gets a sensible category.
        DB::table('books')->whereNull('category')->update(['category' => 'General']);
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn([
                'category', 'original_price', 'stock', 'book_condition', 'condition_notes', 'pages',
                'language', 'format', 'edition', 'published_year', 'table_of_contents', 'gallery', 'is_featured',
            ]);
        });
    }
};
