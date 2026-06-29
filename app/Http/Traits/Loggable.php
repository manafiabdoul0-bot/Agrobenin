<?php

namespace App\Traits;

use App\Models\Log;
use Illuminate\Support\Str;

trait Loggable
{
    /**
     * Créer un log pour cette méthode
     */
    protected function log($action, $description = null, $data = null, $type = 'info', $category = 'system')
    {
        return Log::create([
            'user_id' => auth()->id(),
            'type' => $type,
            'action' => $action,
            'description' => $description ?? $action,
            'category' => $category,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'route' => request()->route() ? request()->route()->getName() : null,
            'method' => request()->method(),
            'data' => $data,
            'duration' => defined('LARAVEL_START') ? round((microtime(true) - LARAVEL_START) * 1000) : null,
            'memory_usage' => memory_get_usage(),
            'status_code' => http_response_code() ?: 200,
        ]);
    }

    /**
     * Log d'information
     */
    protected function logInfo($action, $description = null, $data = null, $category = 'system')
    {
        return $this->log($action, $description, $data, 'info', $category);
    }

    /**
     * Log de succès
     */
    protected function logSuccess($action, $description = null, $data = null, $category = 'system')
    {
        return $this->log($action, $description, $data, 'success', $category);
    }

    /**
     * Log d'avertissement
     */
    protected function logWarning($action, $description = null, $data = null, $category = 'system')
    {
        return $this->log($action, $description, $data, 'warning', $category);
    }

    /**
     * Log d'erreur
     */
    protected function logError($action, $description = null, $data = null, $category = 'system')
    {
        return $this->log($action, $description, $data, 'error', $category);
    }

    /**
     * Log d'administration
     */
    protected function logAdmin($action, $description = null, $data = null)
    {
        return $this->log($action, $description, $data, 'info', 'admin');
    }
}