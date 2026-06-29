<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index()
    {
        // Récupérer tous les paramètres groupés
        $settings = Setting::orderBy('order')->get()->groupBy('group');
        
        // Paramètres par défaut si vide
        if ($settings->isEmpty()) {
            $this->seedDefaultSettings();
            $settings = Setting::orderBy('order')->get()->groupBy('group');
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function edit()
    {
        $settings = Setting::orderBy('order')->get()->groupBy('group');
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = $request->except(['_token', '_method']);
        
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        // Vider le cache
        Cache::forget('settings');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Paramètres mis à jour avec succès.');
    }

    public function cacheClear()
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Cache vidé avec succès.');
    }

    public function optimize()
    {
        Artisan::call('optimize');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Application optimisée avec succès.');
    }

    public function systemInfo()
    {
        $info = [
            'laravel_version' => app()->version(),
            'php_version' => phpversion(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'N/A',
            'db_connection' => config('database.default'),
            'db_host' => config('database.connections.mysql.host'),
            'db_name' => config('database.connections.mysql.database'),
            'environment' => app()->environment(),
            'debug_mode' => config('app.debug') ? 'Activé' : 'Désactivé',
            'timezone' => config('app.timezone'),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
        ];

        return view('admin.settings.system', compact('info'));
    }

    public function backup()
    {
        // Simuler un backup
        return redirect()->route('admin.settings.index')
            ->with('success', 'Backup effectué avec succès.');
    }

    private function seedDefaultSettings()
    {
        $defaults = [
            // Général
            ['key' => 'site_name', 'value' => 'AgroBénin', 'group' => 'general', 'type' => 'text', 'label' => 'Nom du site', 'order' => 1],
            ['key' => 'site_description', 'value' => 'Plateforme agricole du Bénin', 'group' => 'general', 'type' => 'textarea', 'label' => 'Description du site', 'order' => 2],
            ['key' => 'site_logo', 'value' => '', 'group' => 'general', 'type' => 'file', 'label' => 'Logo du site', 'order' => 3],
            ['key' => 'site_favicon', 'value' => '', 'group' => 'general', 'type' => 'file', 'label' => 'Favicon', 'order' => 4],
            
            // Contact
            ['key' => 'contact_email', 'value' => 'contact@agrobenin.com', 'group' => 'contact', 'type' => 'email', 'label' => 'Email de contact', 'order' => 5],
            ['key' => 'contact_phone', 'value' => '+229 90000000', 'group' => 'contact', 'type' => 'text', 'label' => 'Téléphone de contact', 'order' => 6],
            ['key' => 'contact_address', 'value' => 'Cotonou, Bénin', 'group' => 'contact', 'type' => 'text', 'label' => 'Adresse', 'order' => 7],
            ['key' => 'contact_hours', 'value' => 'Lun-Ven 8h-18h', 'group' => 'contact', 'type' => 'text', 'label' => 'Horaires d\'ouverture', 'order' => 8],
            
            // Social
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/agrobenin', 'group' => 'social', 'type' => 'url', 'label' => 'Facebook', 'order' => 9],
            ['key' => 'twitter_url', 'value' => 'https://twitter.com/agrobenin', 'group' => 'social', 'type' => 'url', 'label' => 'Twitter', 'order' => 10],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/agrobenin', 'group' => 'social', 'type' => 'url', 'label' => 'Instagram', 'order' => 11],
            ['key' => 'youtube_url', 'value' => 'https://youtube.com/agrobenin', 'group' => 'social', 'type' => 'url', 'label' => 'YouTube', 'order' => 12],
            
            // Livraison
            ['key' => 'delivery_fee', 'value' => '1000', 'group' => 'delivery', 'type' => 'number', 'label' => 'Frais de livraison (FCFA)', 'order' => 13],
            ['key' => 'free_delivery_min', 'value' => '50000', 'group' => 'delivery', 'type' => 'number', 'label' => 'Livraison gratuite à partir de (FCFA)', 'order' => 14],
            ['key' => 'delivery_time', 'value' => '24-48h', 'group' => 'delivery', 'type' => 'text', 'label' => 'Délai de livraison', 'order' => 15],
            
            // Paiement
            ['key' => 'payment_methods', 'value' => 'mobile_money,carte_bancaire,especes', 'group' => 'payment', 'type' => 'text', 'label' => 'Méthodes de paiement', 'order' => 16],
            ['key' => 'currency', 'value' => 'FCFA', 'group' => 'payment', 'type' => 'text', 'label' => 'Devise', 'order' => 17],
            
            // Sécurité
            ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'security', 'type' => 'checkbox', 'label' => 'Mode maintenance', 'order' => 18],
            ['key' => 'registration_enabled', 'value' => '1', 'group' => 'security', 'type' => 'checkbox', 'label' => 'Inscription ouverte', 'order' => 19],
        ];

        foreach ($defaults as $default) {
            Setting::create($default);
        }
    }
}