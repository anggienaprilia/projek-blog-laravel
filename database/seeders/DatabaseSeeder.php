<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Category;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run() // : void
    {
        

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name' => 'Ryu Geheboi',
            'username' => 'ryugeheboi',
            'email' => 'ryugeheboi@gmail.com',
            'password' => bcrypt('geheboi123')
        ]);

        // User::create([
        //     'name' => 'Gin Geheboi',
        //     'email' => 'gingeheboi@gmail.com',
        //     'password' => bcrypt('geheboi123')
        // ]);

        User::factory(3)->create();

        Category::create([
            'name' => 'Web Programming',
            'slug' => 'web-programming'
        ]);

        Category::create([
            'name' => 'Personal',
            'slug' => 'personal'
        ]);

        Category::create([
            'name' => 'Web-Design',
            'slug' => 'web-design'
        ]);

        Post::factory(20)->create();

        // Post::create([
        //     'title' => 'Judul Pertama',
        //     'slug' => 'judul-pertama',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod.',
        //     'body' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Illo aliquam velit similique nam, neque ex veritatis quas dignissimos tenetur quos necessitatibus ipsam fuga dolorum ab provident quibusdam, consequatur delectus. Facere earum blanditiis consequuntur corporis nesciunt illo quam asperiores minus dicta voluptates aliquid in, quod dolor dolorum tempora facilis, deleniti adipisci? Nihil, temporibus assumenda! Incidunt nostrum ad ea laudantium, nobis quisquam, sunt, quae nesciunt suscipit eius rem adipisci assumenda esse ut qui voluptates labore praesentium natus corporis quis explicabo doloribus deleniti? Aliquid quo quaerat architecto fugit aspernatur! Itaque reiciendis optio dignissimos aliquam esse numquam mollitia provident exercitationem, ullam eaque modi dolorem!',
        //     'category_id' => 1,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul ke Dua',
        //     'slug' => 'judul-ke-dua',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod.',
        //     'body' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Illo aliquam velit similique nam, neque ex veritatis quas dignissimos tenetur quos necessitatibus ipsam fuga dolorum ab provident quibusdam, consequatur delectus. Facere earum blanditiis consequuntur corporis nesciunt illo quam asperiores minus dicta voluptates aliquid in, quod dolor dolorum tempora facilis, deleniti adipisci? Nihil, temporibus assumenda! Incidunt nostrum ad ea laudantium, nobis quisquam, sunt, quae nesciunt suscipit eius rem adipisci assumenda esse ut qui voluptates labore praesentium natus corporis quis explicabo doloribus deleniti? Aliquid quo quaerat architecto fugit aspernatur! Itaque reiciendis optio dignissimos aliquam esse numquam mollitia provident exercitationem, ullam eaque modi dolorem!',
        //     'category_id' => 1,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul ke Tiga',
        //     'slug' => 'judul-ke-tiga',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod.',
        //     'body' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Illo aliquam velit similique nam, neque ex veritatis quas dignissimos tenetur quos necessitatibus ipsam fuga dolorum ab provident quibusdam, consequatur delectus. Facere earum blanditiis consequuntur corporis nesciunt illo quam asperiores minus dicta voluptates aliquid in, quod dolor dolorum tempora facilis, deleniti adipisci? Nihil, temporibus assumenda! Incidunt nostrum ad ea laudantium, nobis quisquam, sunt, quae nesciunt suscipit eius rem adipisci assumenda esse ut qui voluptates labore praesentium natus corporis quis explicabo doloribus deleniti? Aliquid quo quaerat architecto fugit aspernatur! Itaque reiciendis optio dignissimos aliquam esse numquam mollitia provident exercitationem, ullam eaque modi dolorem!',
        //     'category_id' => 2,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul ke Empat',
        //     'slug' => 'judul-ke-empat',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod.',
        //     'body' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Illo aliquam velit similique nam, neque ex veritatis quas dignissimos tenetur quos necessitatibus ipsam fuga dolorum ab provident quibusdam, consequatur delectus. Facere earum blanditiis consequuntur corporis nesciunt illo quam asperiores minus dicta voluptates aliquid in, quod dolor dolorum tempora facilis, deleniti adipisci? Nihil, temporibus assumenda! Incidunt nostrum ad ea laudantium, nobis quisquam, sunt, quae nesciunt suscipit eius rem adipisci assumenda esse ut qui voluptates labore praesentium natus corporis quis explicabo doloribus deleniti? Aliquid quo quaerat architecto fugit aspernatur! Itaque reiciendis optio dignissimos aliquam esse numquam mollitia provident exercitationem, ullam eaque modi dolorem!',
        //     'category_id' => 2,
        //     'user_id' => 2
        // ]);
    }
}
