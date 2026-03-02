<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
            ]
        );

        // Settings (single row with direct columns)
        if (Setting::count() === 0) {
            Setting::create([
                'site_name' => 'Studio Beleza',
                'primary_color' => '#c8a96e',
                'secondary_color' => '#FFFFFF',
                'whatsapp_number' => '5511999999999',
            ]);
        }

        // Sections
        $sections = [
            [
                'slug' => 'hero',
                'title' => 'Sua Beleza, Nossa Paixão',
                'subtitle' => 'Tratamentos estéticos avançados para realçar o que você tem de melhor.',
                'is_visible' => true,
            ],
            [
                'slug' => 'about',
                'title' => 'Profissional Dedicada a Você',
                'subtitle' => 'Anos de experiência e dedicação em estética avançada',
                'body_text' => '<p>Somos um estúdio de estética especializado em tratamentos de alta qualidade. Nossa equipe é composta por profissionais altamente treinados, comprometidos em proporcionar resultados excepcionais para cada cliente.</p><p>Utilizamos os melhores produtos e técnicas do mercado para garantir sua satisfação e bem-estar.</p>',
                'is_visible' => true,
            ],
        ];

        foreach ($sections as $section) {
            Section::firstOrCreate(['slug' => $section['slug']], $section);
        }

        // Services
        $services = [
            [
                'name' => 'Limpeza de Pele',
                'description' => 'Tratamento profundo que remove impurezas e revitaliza a pele, deixando-a com aspecto jovem e saudável.',
            ],
            [
                'name' => 'Preenchimento Labial',
                'description' => 'Procedimento estético para volumizar e contornar os lábios, proporcionando um resultado natural e harmonioso.',
            ],
            [
                'name' => 'Micropigmentação',
                'description' => 'Técnica semipermanente para realçar sobrancelhas, contorno de olhos e lábios com um resultado duradouro.',
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }
    }
}
