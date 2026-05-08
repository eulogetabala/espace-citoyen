<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ConsultationSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title'         => 'Modernisation des Infrastructures et Services de Base (Eau, Électricité) - Édition 2025',
                'description'   => 'Consultation citoyenne sur l\'accès à l\'eau, à l\'électricité et la modernisation des services de base pour les territoires. Votre avis éclaire les priorités du CESE.',
                'image_url'     => 'https://images.unsplash.com/photo-1621905252585-e3f71d9423af?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'infrastructures',
                'appreciations' => 16,
                'created_at'    => '2025-06-15 12:00:00',
            ],
            [
                'title'         => 'Diversification de l\'Économie post-pétrole - Édition 2023',
                'description'   => 'Partagez vos propositions pour une économie plus résiliente et diversifiée, au service du développement national.',
                'image_url'     => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'economie',
                'appreciations' => 52,
                'created_at'    => '2025-06-14 12:00:00',
            ],
            [
                'title'         => 'Accompagnement de l\'Entrepreneuriat Féminin et Secteur Informel - Édition 2024',
                'description'   => 'Consultation sur l\'autonomisation économique des femmes et l\'accompagnement des activités du secteur informel.',
                'image_url'     => 'https://images.unsplash.com/photo-1556761176-b413da4baf72?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'entrepreneuriat',
                'appreciations' => 7,
                'created_at'    => '2025-06-13 12:00:00',
            ],
            [
                'title'         => 'Adéquation Emploi-Formation pour la Jeunesse Congolaise - Édition 2026',
                'description'   => 'Quelles formations et quels dispositifs pour mieux préparer les jeunes à l\'emploi ? Exprimez-vous.',
                'image_url'     => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'emploi',
                'appreciations' => 139,
                'created_at'    => '2025-06-12 12:00:00',
            ],
            [
                'title'         => 'Adéquation Emploi-Formation pour la Jeunesse Congolaise (Consultation N°905)',
                'description'   => 'Consultation citoyenne sur l\'adéquation entre l\'offre de formation et les besoins du marché du travail.',
                'image_url'     => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'emploi',
                'appreciations' => 150,
                'created_at'    => '2025-06-11 12:00:00',
            ],
            [
                'title'         => 'Diversification de l\'Économie post-pétrole (Consultation N°725)',
                'description'   => 'Vos contributions pour des filières économiques durables au-delà du pétrole.',
                'image_url'     => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'economie',
                'appreciations' => 32,
                'created_at'    => '2025-06-10 12:00:00',
            ],
            [
                'title'         => 'Amélioration du Système de Santé de Proximité et CAMU (Consultation N°403)',
                'description'   => 'Renforcer la santé de proximité et la couverture maladie universelle : partagez vos constats et idées.',
                'image_url'     => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'sante',
                'appreciations' => 14,
                'created_at'    => '2025-06-09 12:00:00',
            ],
            [
                'title'         => 'Amélioration du Système de Santé de Proximité et CAMU - Édition 2024',
                'description'   => 'Bilan et perspectives pour la santé communautaire et le CAMU. Consultation close — résultats intégrés aux travaux du CESE.',
                'image_url'     => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'closed',
                'theme_slug'    => 'sante',
                'appreciations' => 112,
                'created_at'    => '2025-06-08 12:00:00',
            ],
            [
                'title'         => 'Adéquation Emploi-Formation pour la Jeunesse Congolaise (Consultation N°839)',
                'description'   => 'Consultation terminée sur les parcours emploi-formation. Les synthèses sont disponibles auprès du CESE.',
                'image_url'     => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'closed',
                'theme_slug'    => 'emploi',
                'appreciations' => 39,
                'created_at'    => '2025-06-07 12:00:00',
            ],
            [
                'title'         => 'Amélioration du Système de Santé de Proximité et CAMU - Édition 2023',
                'description'   => 'Consultation citoyenne sur l\'accès aux soins de proximité et la qualité des services de santé.',
                'image_url'     => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'sante',
                'appreciations' => 38,
                'created_at'    => '2025-06-06 12:00:00',
            ],
            [
                'title'         => 'Préservation du Bassin du Congo et Lutte contre le Changement Climatique (Consultation N°603)',
                'description'   => 'Consultation close sur la préservation écologique du bassin du Congo et l\'adaptation climatique.',
                'image_url'     => 'https://images.unsplash.com/photo-1441974236537-42073c36f0f8?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'closed',
                'theme_slug'    => 'environnement',
                'appreciations' => 50,
                'created_at'    => '2025-06-05 12:00:00',
            ],
            [
                'title'         => 'Diversification de l\'Économie post-pétrole (Consultation N°245)',
                'description'   => 'Propositions citoyennes pour accélérer la diversification économique du pays.',
                'image_url'     => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'economie',
                'appreciations' => 49,
                'created_at'    => '2025-06-04 12:00:00',
            ],
            [
                'title'         => 'Préservation du Bassin du Congo et Lutte contre le Changement Climatique - Édition 2024',
                'description'   => 'Consultation terminée — enjeux forestiers, biodiversité et transition écologique.',
                'image_url'     => 'https://images.unsplash.com/photo-1441974236537-42073c36f0f8?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'closed',
                'theme_slug'    => 'environnement',
                'appreciations' => 26,
                'created_at'    => '2025-06-03 12:00:00',
            ],
            [
                'title'         => 'Accompagnement de l\'Entrepreneuriat Féminin et Secteur Informel (Consultation N°368)',
                'description'   => 'Renforcer l\'appui aux femmes entrepreneures et la formalisation du secteur informel.',
                'image_url'     => 'https://images.unsplash.com/photo-1556761176-b413da4baf72?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'entrepreneuriat',
                'appreciations' => 80,
                'created_at'    => '2025-06-02 12:00:00',
            ],
            [
                'title'         => 'Amélioration du Système de Santé de Proximité et CAMU - Édition 2025',
                'description'   => 'Consultation en cours sur les priorités pour la santé de proximité et le dispositif CAMU.',
                'image_url'     => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'status'        => 'open',
                'theme_slug'    => 'sante',
                'appreciations' => 108,
                'created_at'    => '2025-06-01 12:00:00',
            ],
        ];

        $this->db->table('consultations')->insertBatch($data);
    }
}
