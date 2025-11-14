<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $templates = [
            // Wedding templates
            [
                'name' => 'Դասական',
                'icon' => '💎',
                'description' => 'Էլեգանտ և ժամանակակից դիզայն',
                'price' => 15000,
                'category' => 'wedding',
                'path' => 'invite/1',
                'is_active' => true,
            ],
            [
                'name' => 'Ռոմանտիկ',
                'icon' => '🌹',
                'description' => 'Սիրո և ռոմանտիկայի ոգով',
                'price' => 18000,
                'category' => 'wedding',
                'path' => 'invite/2',
                'is_active' => true,
            ],
            [
                'name' => 'Մինիմալիստ',
                'icon' => '✨',
                'description' => 'Պարզ և նրբագեղ',
                'price' => 12000,
                'category' => 'wedding',
                'path' => 'invite/3',
                'is_active' => true,
            ],
            [
                'name' => 'Լյուքս',
                'icon' => '👑',
                'description' => 'Պրեմիում որակ',
                'price' => 25000,
                'category' => 'wedding',
                'path' => 'invite/4',
                'is_active' => true,
            ],
            [
                'name' => 'Ծաղիկներ',
                'icon' => '🌸',
                'description' => 'Ծաղկային մոտիվներ',
                'price' => 16000,
                'category' => 'wedding',
                'path' => 'invite/5',
                'is_active' => true,
            ],
            [
                'name' => 'Ոսկե',
                'icon' => '🏆',
                'description' => 'Ոսկե մետաղական էֆեկտներ',
                'price' => 22000,
                'category' => 'wedding',
                'path' => 'invite/6',
                'is_active' => true,
            ],
            // Baptism templates
            [
                'name' => 'Մկրտության դասական',
                'icon' => '⛪',
                'description' => 'Դասական և էլեգանտ դիզայն',
                'price' => 14000,
                'category' => 'baptism',
                'path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Մկրտության գունեղ',
                'icon' => '🎨',
                'description' => 'Գունեղ և ուրախ',
                'price' => 15000,
                'category' => 'baptism',
                'path' => null,
                'is_active' => true,
            ],
            // Birthday templates
            [
                'name' => 'Ծննդյան դասական',
                'icon' => '🎂',
                'description' => 'Պարզ և գեղեցիկ',
                'price' => 13000,
                'category' => 'birthday',
                'path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Ծննդյան գունեղ',
                'icon' => '🎉',
                'description' => 'Գունեղ և ուրախ',
                'price' => 15000,
                'category' => 'birthday',
                'path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Ծննդյան թեմատիկ',
                'icon' => '🎈',
                'description' => 'Թեմատիկ դիզայն',
                'price' => 17000,
                'category' => 'birthday',
                'path' => null,
                'is_active' => true,
            ],
            // Corporate templates
            [
                'name' => 'Կորպորատիվ դասական',
                'icon' => '🏢',
                'description' => 'Պրոֆեսիոնալ դիզայն',
                'price' => 12000,
                'category' => 'corporate',
                'path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Կորպորատիվ մոդեռն',
                'icon' => '💼',
                'description' => 'Մոդեռն և էլեգանտ',
                'price' => 15000,
                'category' => 'corporate',
                'path' => null,
                'is_active' => true,
            ],
            // General templates (no category)
            [
                'name' => 'Ծովային',
                'icon' => '🌊',
                'description' => 'Ծովային թեմա',
                'price' => 14000,
                'category' => null,
                'path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Ձմեռային',
                'icon' => '❄️',
                'description' => 'Ձմեռային հեքիաթ',
                'price' => 17000,
                'category' => null,
                'path' => null,
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            Template::create($template);
        }
    }
}
