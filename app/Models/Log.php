<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Log extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont assignables en masse.
     */
    protected $fillable = [
        'user_id',
        'action',
        'description',
        'ip_address',
        'user_agent',
        'data',
        'type',        // info, warning, error, success
        'category',    // auth, admin, user, product, order, payment, system
        'status_code', // Code HTTP (200, 404, 500, etc.)
        'duration',    // Durée en millisecondes
        'memory_usage', // Utilisation mémoire
        'route',       // Route appelée
        'method',      // GET, POST, PUT, DELETE
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'duration' => 'integer',
        'memory_usage' => 'integer',
    ];

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ============================================
    // ACCESSORS (GETTERS)
    // ============================================

    /**
     * Obtenir le type en français
     */
    public function getTypeLabelAttribute()
    {
        $labels = [
            'info' => 'Information',
            'warning' => 'Avertissement',
            'error' => 'Erreur',
            'success' => 'Succès',
        ];
        return $labels[$this->type] ?? $this->type;
    }

    /**
     * Obtenir la couleur du type
     */
    public function getTypeColorAttribute()
    {
        $colors = [
            'info' => 'info',
            'warning' => 'warning',
            'error' => 'danger',
            'success' => 'success',
        ];
        return $colors[$this->type] ?? 'secondary';
    }

    /**
     * Obtenir la catégorie en français
     */
    public function getCategoryLabelAttribute()
    {
        $labels = [
            'auth' => 'Authentification',
            'admin' => 'Administration',
            'user' => 'Utilisateur',
            'product' => 'Produit',
            'order' => 'Commande',
            'payment' => 'Paiement',
            'system' => 'Système',
            'api' => 'API',
            'security' => 'Sécurité',
        ];
        return $labels[$this->category] ?? $this->category;
    }

    /**
     * Obtenir l'icône de la catégorie
     */
    public function getCategoryIconAttribute()
    {
        $icons = [
            'auth' => 'fa-key',
            'admin' => 'fa-user-cog',
            'user' => 'fa-users',
            'product' => 'fa-box',
            'order' => 'fa-shopping-cart',
            'payment' => 'fa-credit-card',
            'system' => 'fa-server',
            'api' => 'fa-code',
            'security' => 'fa-shield-alt',
        ];
        return $icons[$this->category] ?? 'fa-file-alt';
    }

    /**
     * Obtenir le nom de l'utilisateur
     */
    public function getUserNameAttribute()
    {
        return $this->user ? $this->user->name : 'Système';
    }

    /**
     * Obtenir l'email de l'utilisateur
     */
    public function getUserEmailAttribute()
    {
        return $this->user ? $this->user->email : 'system@agrobenin.com';
    }

    /**
     * Obtenir une description formatée
     */
    public function getFormattedDescriptionAttribute()
    {
        $description = $this->description;
        if ($this->data) {
            $description .= ' - ' . json_encode($this->data);
        }
        return $description;
    }

    /**
     * Obtenir la date formatée
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d/m/Y H:i:s');
    }

    /**
     * Obtenir le temps écoulé
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    // ============================================
    // SCOPES (FILTRES)
    // ============================================

    /**
     * Filtrer par type
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Filtrer par catégorie
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Filtrer par utilisateur
     */
    public function scopeUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Filtrer par action
     */
    public function scopeAction($query, $action)
    {
        return $query->where('action', 'LIKE', "%{$action}%");
    }

    /**
     * Filtrer par IP
     */
    public function scopeIp($query, $ip)
    {
        return $query->where('ip_address', $ip);
    }

    /**
     * Filtrer par date
     */
    public function scopeDateBetween($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Filtrer les erreurs
     */
    public function scopeErrors($query)
    {
        return $query->where('type', 'error');
    }

    /**
     * Filtrer les avertissements
     */
    public function scopeWarnings($query)
    {
        return $query->where('type', 'warning');
    }

    /**
     * Filtrer les logs d'administration
     */
    public function scopeAdmin($query)
    {
        return $query->where('category', 'admin');
    }

    /**
     * Filtrer les logs système
     */
    public function scopeSystem($query)
    {
        return $query->where('category', 'system');
    }

    /**
     * Filtrer les logs récents
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Rechercher dans les logs
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('action', 'LIKE', "%{$search}%")
                     ->orWhere('description', 'LIKE', "%{$search}%")
                     ->orWhere('ip_address', 'LIKE', "%{$search}%")
                     ->orWhere('route', 'LIKE', "%{$search}%");
    }

    // ============================================
    // MÉTHODES STATIQUES POUR CRÉER DES LOGS
    // ============================================

    /**
     * Créer un log d'information
     */
    public static function info($action, $description, $data = null, $category = 'system')
    {
        return self::createLog('info', $action, $description, $data, $category);
    }

    /**
     * Créer un log de succès
     */
    public static function success($action, $description, $data = null, $category = 'system')
    {
        return self::createLog('success', $action, $description, $data, $category);
    }

    /**
     * Créer un log d'avertissement
     */
    public static function warning($action, $description, $data = null, $category = 'system')
    {
        return self::createLog('warning', $action, $description, $data, $category);
    }

    /**
     * Créer un log d'erreur
     */
    public static function error($action, $description, $data = null, $category = 'system')
    {
        return self::createLog('error', $action, $description, $data, $category);
    }

    /**
     * Créer un log d'administration
     */
    public static function admin($action, $description, $data = null)
    {
        return self::createLog('info', $action, $description, $data, 'admin');
    }

    /**
     * Créer un log d'authentification
     */
    public static function auth($action, $description, $data = null)
    {
        return self::createLog('info', $action, $description, $data, 'auth');
    }

    /**
     * Créer un log de sécurité
     */
    public static function security($action, $description, $data = null)
    {
        return self::createLog('warning', $action, $description, $data, 'security');
    }

    /**
     * Méthode principale de création de log
     */
    private static function createLog($type, $action, $description, $data = null, $category = 'system')
    {
        $logData = [
            'user_id' => auth()->id(),
            'type' => $type,
            'action' => $action,
            'description' => $description,
            'category' => $category,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'route' => request()->route() ? request()->route()->getName() : null,
            'method' => request()->method(),
            'data' => $data,
            'duration' => defined('LARAVEL_START') ? round((microtime(true) - LARAVEL_START) * 1000) : null,
            'memory_usage' => memory_get_usage(),
        ];

        // Ajouter le code HTTP si disponible
        try {
            $logData['status_code'] = http_response_code();
        } catch (\Exception $e) {
            $logData['status_code'] = 200;
        }

        return self::create($logData);
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Supprimer les logs plus anciens que X jours
     */
    public static function cleanOldLogs($days = 30)
    {
        return self::where('created_at', '<', now()->subDays($days))->delete();
    }

    /**
     * Compter les logs par type
     */
    public static function countByType()
    {
        return self::select('type', \DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();
    }

    /**
     * Compter les logs par catégorie
     */
    public static function countByCategory()
    {
        return self::select('category', \DB::raw('COUNT(*) as count'))
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();
    }

    /**
     * Compter les logs par jour
     */
    public static function countByDay($days = 7)
    {
        return self::select(\DB::raw('DATE(created_at) as date'), \DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->pluck('count', 'date')
            ->toArray();
    }
}