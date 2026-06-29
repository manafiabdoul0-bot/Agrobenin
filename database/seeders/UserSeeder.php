<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. ADMINISTRATEUR PRINCIPAL
        $admin = User::updateOrCreate(
            ['email' => 'admin@agrobenin.com'],
            [
                'name' => 'Admin AgroBénin',
                'password' => Hash::make('password123'), // Mot de passe plus sécurisé
                'role' => 'admin',
                'phone' => '+229 90000000',
                'address' => 'Cotonou, Bénin',
                'city' => 'Cotonou',
                'status' => 'active',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        $this->command->info('✅ Administrateur créé : admin@agrobenin.com / password123');

        // 2. ADMIN SECONDARY (optionnel)
        User::updateOrCreate(
            ['email' => 'superadmin@agrobenin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '+229 91111111',
                'address' => 'Porto-Novo, Bénin',
                'city' => 'Porto-Novo',
                'status' => 'active',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        $this->command->info('✅ Super Admin créé : superadmin@agrobenin.com / password123');

        // 3. AGRICULTEURS
        $agriculteurs = [
            [
                'name' => 'Jean Agriculteur',
                'email' => 'jean@agrobenin.com',
                'phone' => '+229 90123456',
                'city' => 'Parakou',
                'address' => 'Parakou, Bénin',
            ],
            [
                'name' => 'Marie Fermière',
                'email' => 'marie@agrobenin.com',
                'phone' => '+229 90789012',
                'city' => 'Abomey',
                'address' => 'Abomey, Bénin',
            ],
            [
                'name' => 'Pierre Cultivateur',
                'email' => 'pierre@agrobenin.com',
                'phone' => '+229 90234567',
                'city' => 'Natitingou',
                'address' => 'Natitingou, Bénin',
            ],
            [
                'name' => 'Sophie Maraîchère',
                'email' => 'sophie@agrobenin.com',
                'phone' => '+229 90890123',
                'city' => 'Ouidah',
                'address' => 'Ouidah, Bénin',
            ],
            [
                'name' => 'Lucas Producteur',
                'email' => 'lucas@agrobenin.com',
                'phone' => '+229 90456789',
                'city' => 'Dassa-Zoumé',
                'address' => 'Dassa-Zoumé, Bénin',
            ],
        ];

        foreach ($agriculteurs as $agri) {
            User::updateOrCreate(
                ['email' => $agri['email']],
                [
                    'name' => $agri['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'agriculteur',
                    'phone' => $agri['phone'],
                    'address' => $agri['address'],
                    'city' => $agri['city'],
                    'status' => 'active',
                    'email_verified_at' => now(),
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now(),
                ]
            );
        }
        $this->command->info('✅ ' . count($agriculteurs) . ' agriculteurs créés');

        // 4. ACHETEURS
        $acheteurs = [
            [
                'name' => 'Acheteur 1 - Commerçant',
                'email' => 'acheteur1@agrobenin.com',
                'phone' => '+229 91000001',
                'city' => 'Cotonou',
            ],
            [
                'name' => 'Acheteur 2 - Grossiste',
                'email' => 'acheteur2@agrobenin.com',
                'phone' => '+229 91000002',
                'city' => 'Porto-Novo',
            ],
            [
                'name' => 'Acheteur 3 - Restaurateur',
                'email' => 'acheteur3@agrobenin.com',
                'phone' => '+229 91000003',
                'city' => 'Parakou',
            ],
            [
                'name' => 'Acheteur 4 - Exportateur',
                'email' => 'acheteur4@agrobenin.com',
                'phone' => '+229 91000004',
                'city' => 'Cotonou',
            ],
            [
                'name' => 'Acheteur 5 - Coopérative',
                'email' => 'acheteur5@agrobenin.com',
                'phone' => '+229 91000005',
                'city' => 'Abomey',
            ],
            [
                'name' => 'Acheteur 6 - Détailant',
                'email' => 'acheteur6@agrobenin.com',
                'phone' => '+229 91000006',
                'city' => 'Ouidah',
            ],
            [
                'name' => 'Acheteur 7 - Transformateur',
                'email' => 'acheteur7@agrobenin.com',
                'phone' => '+229 91000007',
                'city' => 'Dassa-Zoumé',
            ],
            [
                'name' => 'Acheteur 8 - Distributeur',
                'email' => 'acheteur8@agrobenin.com',
                'phone' => '+229 91000008',
                'city' => 'Natitingou',
            ],
            [
                'name' => 'Acheteur 9 - Supermarché',
                'email' => 'acheteur9@agrobenin.com',
                'phone' => '+229 91000009',
                'city' => 'Cotonou',
            ],
            [
                'name' => 'Acheteur 10 - Marchand',
                'email' => 'acheteur10@agrobenin.com',
                'phone' => '+229 91000010',
                'city' => 'Porto-Novo',
            ],
        ];

        foreach ($acheteurs as $acheteur) {
            User::updateOrCreate(
                ['email' => $acheteur['email']],
                [
                    'name' => $acheteur['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'acheteur',
                    'phone' => $acheteur['phone'],
                    'address' => $acheteur['city'] . ', Bénin',
                    'city' => $acheteur['city'],
                    'status' => rand(0, 10) > 2 ? 'active' : 'inactive', // 20% inactifs
                    'email_verified_at' => rand(0, 10) > 1 ? now() : null, // 10% non vérifiés
                    'created_at' => now()->subDays(rand(1, 60)),
                    'updated_at' => now(),
                ]
            );
        }
        $this->command->info('✅ ' . count($acheteurs) . ' acheteurs créés');

        // 5. QUELQUES UTILISATEURS AVEC DES STATUTS DIFFÉRENTS
        $statutsDifferents = [
            [
                'name' => 'Utilisateur Suspendu',
                'email' => 'suspendu@agrobenin.com',
                'role' => 'acheteur',
                'status' => 'suspended',
                'city' => 'Cotonou',
                'phone' => '+229 91999999',
            ],
            [
                'name' => 'Utilisateur Inactif',
                'email' => 'inactif@agrobenin.com',
                'role' => 'agriculteur',
                'status' => 'inactive',
                'city' => 'Parakou',
                'phone' => '+229 91888888',
            ],
            [
                'name' => 'Utilisateur Non Vérifié',
                'email' => 'nonverifie@agrobenin.com',
                'role' => 'acheteur',
                'status' => 'active',
                'city' => 'Abomey',
                'phone' => '+229 91777777',
                'email_verified_at' => null,
            ],
        ];

        foreach ($statutsDifferents as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password123'),
                    'role' => $user['role'],
                    'phone' => $user['phone'],
                    'address' => $user['city'] . ', Bénin',
                    'city' => $user['city'],
                    'status' => $user['status'],
                    'email_verified_at' => $user['email_verified_at'] ?? now(),
                    'created_at' => now()->subDays(rand(5, 45)),
                    'updated_at' => now(),
                ]
            );
        }
        $this->command->info('✅ Utilisateurs avec statuts spéciaux créés');

        // 6. RÉSUMÉ FINAL
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalAgriculteurs = User::where('role', 'agriculteur')->count();
        $totalAcheteurs = User::where('role', 'acheteur')->count();
        $totalActifs = User::where('status', 'active')->count();
        $totalInactifs = User::where('status', 'inactive')->count();
        $totalSuspendus = User::where('status', 'suspended')->count();

        $this->command->newLine();
        $this->command->info('📊 RÉSUMÉ DES UTILISATEURS CRÉÉS');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->line("📌 Total utilisateurs : {$totalUsers}");
        $this->command->line("🔹 Admins : {$totalAdmins}");
        $this->command->line("🔸 Agriculteurs : {$totalAgriculteurs}");
        $this->command->line("🔹 Acheteurs : {$totalAcheteurs}");
        $this->command->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->command->line("🟢 Actifs : {$totalActifs}");
        $this->command->line("🟡 Inactifs : {$totalInactifs}");
        $this->command->line("🔴 Suspendus : {$totalSuspendus}");
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->newLine();
        $this->command->info('🔑 Identifiants de connexion :');
        $this->command->line('   Email : admin@agrobenin.com');
        $this->command->line('   Mot de passe : password123');
        $this->command->newLine();
        $this->command->info('✅ Seeder exécuté avec succès ! 🎉');
    }
}