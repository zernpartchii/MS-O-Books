<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn');
            $table->string('title');
            $table->string('author');
            $table->string('image');
            $table->text('description');
            $table->string('bookType');
            $table->decimal('price');
            $table->string('publisher');
            $table->integer('users_id');
            $table->timestamps();
        });

        DB::table('books')->insert([
            [
                'id' => 30,
                'isbn' => '978-1-1180-2669-4',
                'title' => 'Professional JavaScript for Web Developers, 3rd Edition',
                'author' => 'Nicholas C. Zakas',
                'image' => '1686446296.pro_js.jpg',
                'description' => 'If you want to achieve JavaScript\'s full potential, it is critical to understand its nature, history, and limitations. To that end, this updated version of the bestseller by veteran author and JavaScript guru Nicholas C. Zakas covers JavaScript from its very beginning to the present-day incarnations including the DOM, Ajax, and more.',
                'bookType' => 'BN',
                'price' => 1200.00,
                'publisher' => 'Wrox',
                'users_id' => 1,

            ],
            [
                'id' => 31,
                'isbn' => '978-1-4571-0402-2',
                'title' => 'Professional ASP.NET 4 in C# and VB',
                'author' => 'Scott Hanselman',
                'image' => '1686446479.pro_asp4.jpg',
                'description' => 'ASP.NET is about making you as productive as possible when building fast and secure web applications. Each release of ASP.NET gets better and removes a lot of the tedious code that you previously needed to put in place, making common ASP.NET tasks easier. With this book, an unparalleled team of authors walks you through the full breadth of ASP.NET and the new and exciting capabilities of ASP.NET 4. The authors also show you how to maximize the abundance of features that ASP.NET offers to make your development process smoother and more efficient.',
                'bookType' => 'BN',
                'price' => 1100.00,
                'publisher' => 'Wrox',
                'users_id' => 1,

            ],
            [
                'id' => 32,
                'isbn' => '978-0-7303-1484-4',
                'title' => 'Doing Good By Doing Good',
                'author' => 'Peter Baines',
                'image' => '1686446565.doing_good.jpg',
                'description' => 'Doing Good by Doing Good shows companies how to improve the bottom line by implementing an engaging, authentic, and business-enhancing program that helps staff and business thrive. International CSR consultant Peter Baines draws upon lessons learnt from the challenges faced in his career as a police officer, forensic investigator, and founder of Hands Across the Water to describe the Australian CSR landscape, and the factors that make up a program that benefits everyone involved. Case studies illustrate the real effect of CSR on both business and society, with clear guidance toward maximizing involvement, engaging all employees, and improving the bottom line. The case studies draw out the companies that are focusing on creating shared value in meeting the challenges of society whilst at the same time bringing strong economic returns.',
                'bookType' => 'BN',
                'price' => 1000.00,
                'publisher' => 'Wiley',
                'users_id' => 1,

            ],
            [
                'id' => 33,
                'isbn' => '978-1-118-94924-5',
                'title' => 'Programmable Logic Controllers',
                'author' => 'Dag H. Hanssen',
                'image' => '1686446611.logic_program.jpg',
                'description' => 'Widely used across industrial and manufacturing automation, Programmable Logic Controllers (PLCs) perform a broad range of electromechanical tasks with multiple input and output arrangements, designed specifically to cope in severe environmental conditions such as automotive and chemical plants. Programmable Logic Controllers: A Practical Approach using CoDeSys is a hands-on guide to rapidly gain proficiency in the development and operation of PLCs based on the IEC 61131-3 standard.',
                'bookType' => 'SH',
                'price' => 1250.00,
                'publisher' => 'Wiley',
                'users_id' => 1,

            ],
            [
                'id' => 34,
                'isbn' => '978-1-44937-019-0',
                'title' => 'Learning Web App Development',
                'author' => 'Semmy Purewal',
                'image' => '1686446697.web_app_dev.jpg',
                'description' => 'Grasp the fundamentals of web application development by building a simple database-backed app from scratch, using HTML, JavaScript, and other open source tools. Through hands-on tutorials, this practical guide shows inexperienced web app developers how to create a user interface, write a server, build client-server communication, and use a cloud-based service to deploy the application.',
                'bookType' => 'SH',
                'price' => 700.00,
                'publisher' => 'O\'Reilly Media',
                'users_id' => 1,

            ],
            [
                'id' => 35,
                'isbn' => '978-1-44937-075-6',
                'title' => 'Beautiful JavaScript',
                'author' => 'Anton Kovalyov',
                'image' => '1686446745.beauty_js.jpg',
                'description' => 'JavaScript is arguably the most polarizing and misunderstood programming language in the world. Many have attempted to replace it as the language of the Web, but JavaScript has survived, evolved, and thrived. Why did a language created in such hurry succeed where others failed? This guide gives you a rare glimpse into JavaScript from people intimately familiar with it.',
                'bookType' => 'SH',
                'price' => 800.00,
                'publisher' => 'O\'Reilly Media',
                'users_id' => 1,

            ],
            [
                'id' => 36,
                'isbn' => '978-1-49192-706-9',
                'title' => 'C# 6.0 in a Nutshell, 6th Edition',
                'author' => 'Joseph Albahari, Ben Albahari',
                'image' => '1686446789.c_sharp_6.jpg',
                'description' => 'When you have questions about C# 6.0 or the .NET CLR and its core Framework assemblies, this bestselling guide has the answers you need. C# has become a language of unusual flexibility and breadth since its premiere in 2000, but this continual growth means there\'s still much more to learn. Organized around concepts and use cases, this thoroughly updated sixth edition provides intermediate and advanced programmers with a concise map of C# and .NET knowledge.',
                'bookType' => 'BN',
                'price' => 1300.00,
                'publisher' => 'O\'Reilly Media',
                'users_id' => 1,

            ],
            [
                'id' => 37,
                'isbn' => '978-1-484216-40-8',
                'title' => 'Android Studio New Media Fundamentals',
                'author' => 'Wallace Jackson',
                'image' => '1686446851.android_studio.jpg',
                'description' => 'Android Studio New Media Fundamentals is a new media primer covering concepts central to multimedia production for Android including digital imagery, digital audio, digital video, digital illustration and 3D, using open source software packages such as GIMP, Audacity, Blender, and Inkscape.',
                'bookType' => 'BN',
                'price' => 1500.00,
                'publisher' => 'Apress',
                'users_id' => 1,

            ],
            [
                'id' => 38,
                'isbn' => '978-1-484217-26-9',
                'title' => 'C++ 14 Quick Syntax Reference, 2nd Edition',
                'author' => 'Mikael Olsson',
                'image' => '1686446895.c_14_quick.jpg',
                'description' => 'This updated handy quick C++ 14 guide is a condensed code and syntax reference based on the newly updated C++ 14 release of the popular programming language. It presents the essential C++ syntax in a well-organized format that can be used as a handy reference.',
                'bookType' => 'SH',
                'price' => 1450.00,
                'publisher' => 'Apress',
                'users_id' => 1,

            ],
            [
                'id' => 39,
                'isbn' => '978-0-321-94786-4',
                'title' => 'Learning Mobile App Development',
                'author' => 'Jakob Iversen, Michael Eierman',
                'image' => '1686447005.mobile_app.jpg',
                'description' => 'Get started with Apache Cordova and Microsoft Azure App Services; Learn about the lifecycle of a mobile app and its core components; Use TypeScript to build Cordova/PhoneGap and Ionic apps;',
                'bookType' => 'BN',
                'price' => 1100.00,
                'publisher' => 'Addison-Wesley Professional',
                'users_id' => 1,

            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books_tables');
        DB::table('books')->whereIn('id', [30, 31, 32, 33, 34, 35, 36, 37, 38, 39])->delete();
    }
};
