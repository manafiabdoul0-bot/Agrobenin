<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs qui sont assignables en masse.
     */
    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'phone', 
        'role', 
        'address', 
        'city', 
        'ifu_number',    // Numéro NPI / NIN
        'id_card_image', // Chemin de la photo de la carte
        'avatar',        // Avatar de l'utilisateur
        'status',        // active, inactive, suspended
        'email_verified_at',
    ];

    /**
     * Les attributs qui doivent être cachés pour les tableaux.
     */
    protected $hidden = [
        'password', 
        'remember_token',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // RELATIONS
    // ============================================

    /**
     * Un utilisateur (agriculteur) peut avoir plusieurs produits
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Un utilisateur (acheteur) peut passer plusieurs commandes
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Un utilisateur peut avoir plusieurs paiements
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Un utilisateur peut avoir plusieurs notifications
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Un utilisateur peut avoir plusieurs favoris
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Un utilisateur peut avoir plusieurs avis
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Un utilisateur peut avoir plusieurs logs
     */
    public function logs()
    {
        return $this->hasMany(Log::class);
    }

    // ============================================
    // MÉTHODES DE VÉRIFICATION DES RÔLES
    // ============================================

    /**
     * Vérifier si l'utilisateur est administrateur
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifier si l'utilisateur est agriculteur
     */
    public function isAgriculteur()
    {
        return $this->role === 'agriculteur';
    }

    /**
     * Vérifier si l'utilisateur est acheteur
     */
    public function isAcheteur()
    {
        return $this->role === 'acheteur';
    }

    /**
     * Vérifier si l'utilisateur a un rôle spécifique
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Vérifier si l'utilisateur a l'un des rôles spécifiés
     */
    public function hasAnyRole($roles)
    {
        return in_array($this->role, (array) $roles);
    }

    // ============================================
    // MÉTHODES DE VÉRIFICATION DU STATUT
    // ============================================

    /**
     * Vérifier si l'utilisateur est actif
     */
    public function isActive()
    {
        return $this->status === 'active' || $this->status === null;
    }

    /**
     * Vérifier si l'utilisateur est inactif
     */
    public function isInactive()
    {
        return $this->status === 'inactive';
    }

    /**
     * Vérifier si l'utilisateur est suspendu
     */
    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

    // ============================================
    // ACCESSORS (GETTERS)
    // ============================================

    /**
     * Obtenir le nom complet de l'utilisateur
     */
    public function getFullNameAttribute()
    {
        return $this->name;
    }

    /**
     * Obtenir l'avatar de l'utilisateur
     */
    public function getAvatarAttribute($value)
    {
        if ($value) {
            return asset('storage/' . $value);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=16920c&color=fff';
    }

    /**
     * Obtenir le rôle en français
     */
    public function getRoleLabelAttribute()
    {
        $roles = [
            'admin' => 'Administrateur',
            'agriculteur' => 'Agriculteur',
            'acheteur' => 'Acheteur',
        ];
        return $roles[$this->role] ?? $this->role;
    }

    /**
     * Obtenir le statut en français
     */
    public function getStatusLabelAttribute()
    {
        $statuses = [
            'active' => 'Actif',
            'inactive' => 'Inactif',
            'suspended' => 'Suspendu',
        ];
        return $statuses[$this->status] ?? 'Actif';
    }

    /**
     * Obtenir la couleur du statut
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            'active' => 'success',
            'inactive' => 'warning',
            'suspended' => 'danger',
        ];
        return $colors[$this->status] ?? 'success';
    }

    /**
     * Obtenir le nombre de commandes de l'utilisateur
     */
    public function getOrdersCountAttribute()
    {
        return $this->orders()->count();
    }

    /**
     * Obtenir le nombre de produits de l'utilisateur
     */
    public function getProductsCountAttribute()
    {
        return $this->products()->count();
    }

    /**
     * Obtenir le total dépensé par l'utilisateur
     */
    public function getTotalSpentAttribute()
    {
        return $this->payments()->where('status', 'completé')->sum('amount') ?: 0;
    }

    // ============================================
    // MUTATORS (SETTERS)
    // ============================================

    /**
     * Définir le nom de l'utilisateur (capitaliser)
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucwords(strtolower($value));
    }

    /**
     * Définir l'email en minuscules
     */
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    // ============================================
    // SCOPES (FILTRES)
    // ============================================

    /**
     * Filtrer les utilisateurs par rôle
     */
    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Filtrer les utilisateurs actifs
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')->orWhereNull('status');
    }

    /**
     * Filtrer les utilisateurs inactifs
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Filtrer les administrateurs
     */
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Filtrer les agriculteurs
     */
    public function scopeAgriculteurs($query)
    {
        return $query->where('role', 'agriculteur');
    }

    /**
     * Filtrer les acheteurs
     */
    public function scopeAcheteurs($query)
    {
        return $query->where('role', 'acheteur');
    }

    /**
     * Rechercher des utilisateurs par nom ou email
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'LIKE', "%{$search}%")
                     ->orWhere('email', 'LIKE', "%{$search}%")
                     ->orWhere('phone', 'LIKE', "%{$search}%");
    }

    // ============================================
    // MÉTHODES UTILITAIRES
    // ============================================

    /**
     * Vérifier si l'utilisateur a une carte d'identité
     */
    public function hasIdCard()
    {
        return !empty($this->id_card_image);
    }

    /**
     * Vérifier si l'utilisateur a un numéro IFU
     */
    public function hasIfuNumber()
    {
        return !empty($this->ifu_number);
    }

    /**
     * Obtenir l'URL de la carte d'identité
     */
    public function getIdCardUrlAttribute()
    {
        if ($this->id_card_image) {
            return asset('storage/' . $this->id_card_image);
        }
        return null;
    }

    /**
     * Vérifier si l'utilisateur est vérifié
     */
    public function isVerified()
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Marquer l'utilisateur comme vérifié
     */
    public function markAsVerified()
    {
        $this->email_verified_at = now();
        $this->save();
    }

    /**
     * Obtenir les statistiques de l'utilisateur
     */
    public function getStats()
    {
        return [
            'total_orders' => $this->orders()->count(),
            'total_products' => $this->products()->count(),
            'total_payments' => $this->payments()->count(),
            'total_spent' => $this->total_spent,
            'pending_orders' => $this->orders()->where('status', 'en_attente')->count(),
            'completed_orders' => $this->orders()->where('status', 'livrée')->count(),
        ];
    }

    /**
     * Obtenir les notifications non lues
     */
    public function unreadNotifications()
    {
        return $this->notifications()->where('is_read', false);
    }

    /**
     * Compter les notifications non lues
     */
    public function unreadNotificationsCount()
    {
        return $this->unreadNotifications()->count();
    }
}