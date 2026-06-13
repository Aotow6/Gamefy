<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Game;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Article;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name'     => 'Admin Gamefy',
            'email'    => 'admin@gamefy.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Regular users
        $users = collect([
            ['name' => 'Rizky Gamer', 'email' => 'rizky@example.com'],
            ['name' => 'Sinta Play',  'email' => 'sinta@example.com'],
            ['name' => 'Danu XP',     'email' => 'danu@example.com'],
        ])->map(fn($u) => User::create([
            ...$u,
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]));

        // Categories
        $categories = collect([
            ['name' => 'RPG',          'slug' => 'rpg',          'color' => '#e8c614', 'icon' => 'sword'],
            ['name' => 'FPS',          'slug' => 'fps',          'color' => '#e07820', 'icon' => 'target'],
            ['name' => 'Strategy',     'slug' => 'strategy',     'color' => '#7ed321', 'icon' => 'chess'],
            ['name' => 'Battle Royale','slug' => 'battle-royale','color' => '#e85454', 'icon' => 'flame'],
            ['name' => 'MOBA',         'slug' => 'moba',         'color' => '#7c6dfa', 'icon' => 'users'],
        ])->map(fn($c) => Category::create($c));

        // Games
        $games = collect([
            ['name' => 'Elden Ring',      'slug' => 'elden-ring',      'genre' => 'RPG',    'developer' => 'FromSoftware',  'publisher' => 'Bandai Namco'],
            ['name' => 'Valorant',        'slug' => 'valorant',        'genre' => 'FPS',    'developer' => 'Riot Games',    'publisher' => 'Riot Games'],
            ['name' => 'Genshin Impact',  'slug' => 'genshin-impact',  'genre' => 'RPG',    'developer' => 'HoYoverse',     'publisher' => 'HoYoverse'],
            ['name' => 'League of Legends','slug' => 'league-of-legends','genre' => 'MOBA', 'developer' => 'Riot Games',    'publisher' => 'Riot Games'],
            ['name' => 'PUBG',            'slug' => 'pubg',            'genre' => 'Battle Royale','developer' => 'PUBG Corp','publisher' => 'Krafton'],
        ])->map(fn($g) => Game::create($g));

        // Tags
        $tags = collect(['patch-notes','review','guide','tips','esports','update','tier-list','open-world','story-rich','pvp'])
            ->map(fn($t) => Tag::create(['name' => $t, 'slug' => Str::slug($t)]));

        // Articles
        $articlesData = [
            [
                'title'       => 'Elden Ring Nightreign — Full Patch Notes 1.04 Breakdown',
                'excerpt'     => 'FromSoftware merilis patch besar yang membenahi sistem PvP dan weapon arts untuk class Blackblade.',
                'content'     => '<p>FromSoftware akhirnya merilis patch 1.04 untuk Elden Ring Nightreign. Update ini membawa perubahan besar pada keseimbangan game, terutama untuk mode PvP.</p><p>Beberapa perubahan utama yang patut diperhatikan adalah nerf pada Blackblade Weapon Arts yang sebelumnya dianggap terlalu overpowered oleh komunitas.</p><p>Selain itu, bug desync pada multiplayer co-op akhirnya diperbaiki setelah hampir dua bulan sejak laporan pertama muncul.</p>',
                'category_id' => $categories[0]->id,
                'game_id'     => $games[0]->id,
                'tag_ids'     => [$tags[0]->id, $tags[7]->id],
            ],
            [
                'title'       => 'Valorant Episode 9 — Agent Baru & Map Overhaul',
                'excerpt'     => 'Riot Games konfirmasi agent baru dengan kemampuan unik berbasis gravitasi hadir di Episode 9.',
                'content'     => '<p>Episode 9 Valorant hadir dengan banyak kejutan. Agent terbaru bernama Vex membawa mechanic gravitasi yang belum pernah ada sebelumnya di game ini.</p><p>Selain itu, map Bind mendapatkan overhaul besar-besaran yang mengubah beberapa sudut kritis di area A site.</p>',
                'category_id' => $categories[1]->id,
                'game_id'     => $games[1]->id,
                'tag_ids'     => [$tags[1]->id, $tags[5]->id],
            ],
            [
                'title'       => 'Genshin Impact 5.6 — Tier List Karakter Terbaru 2026',
                'excerpt'     => 'Update meta terbaru setelah banner Nahida rerun dan karakter baru Solaris masuk.',
                'content'     => '<p>Meta Genshin Impact terus bergeser setiap patch. Di versi 5.6 ini, karakter Solaris yang baru rilis langsung masuk tier S berkat damage output yang luar biasa.</p><p>Berikut tier list lengkap berdasarkan data dari komunitas global dan Spiral Abyss floor 12.</p>',
                'category_id' => $categories[0]->id,
                'game_id'     => $games[2]->id,
                'tag_ids'     => [$tags[6]->id, $tags[4]->id],
            ],
            [
                'title'       => 'Guide Pemula League of Legends — Cara Cepat Naik Rank',
                'excerpt'     => 'Tips dan strategi untuk pemain baru yang ingin keluar dari Iron dan Silver dalam waktu singkat.',
                'content'     => '<p>Naik rank di League of Legends memang tidak mudah, tapi ada beberapa kebiasaan yang bisa mempercepat proses kamu.</p><p>Pertama, fokus dulu pada 2-3 champion yang kamu kuasai daripada mencoba semua champion baru.</p>',
                'category_id' => $categories[4]->id,
                'game_id'     => $games[3]->id,
                'tag_ids'     => [$tags[3]->id, $tags[2]->id],
            ],
            [
                'title'       => 'PUBG Season 30 — Map Baru Miramar Remastered',
                'excerpt'     => 'Krafton umumkan Miramar mendapat visual overhaul total dengan area baru dan loot distribution yang diubah.',
                'content'     => '<p>PUBG Season 30 membawa nostalgia dengan kembalinya Miramar, namun kali ini dengan tampilan yang jauh lebih modern.</p><p>Texture resolusi tinggi, pencahayaan baru, dan beberapa area tertutup yang sebelumnya kosong kini menjadi hotspot baru.</p>',
                'category_id' => $categories[3]->id,
                'game_id'     => $games[4]->id,
                'tag_ids'     => [$tags[5]->id, $tags[8]->id],
            ],
        ];

        foreach ($articlesData as $data) {
            $tagIds = $data['tag_ids'];
            unset($data['tag_ids']);

            $article = Article::create([
                ...$data,
                'user_id'      => $admin->id,
                'slug'         => Str::slug($data['title']) . '-' . Str::random(5),
                'is_published' => true,
                'published_at' => now()->subDays(rand(1, 30)),
            ]);

            $article->tags()->attach($tagIds);

            // Dummy comments
            foreach ($users->random(rand(1, 3)) as $user) {
                Comment::create([
                    'article_id' => $article->id,
                    'user_id'    => $user->id,
                    'body'       => fake()->sentences(rand(1, 3), true),
                ]);
            }
        }
    }
}