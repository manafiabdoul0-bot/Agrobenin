/**
 * ==========================================================================
 * AGRIBENIN GÉO - CORE ENGINE (GDI SENTINEL v4.2)
 * ==========================================================================
 * Ce fichier gère l'intelligence front-end de la plateforme.
 * Fonctionnalités : Temps réel, Panier Persistant, Notifications Élite.
 */

import './bootstrap';
import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

/**
 * 1. CONFIGURATION DU STORE GLOBAL (ALPINE JS)
 * Permet de partager les données (Panier, Auth) entre toutes les pages.
 */
document.addEventListener('alpine:init', () => {
    Alpine.store('agriSystem', {
        cartCount: 0,
        isOnline: navigator.onLine,
        
        init() {
            // Synchronisation initiale avec la session serveur
            this.syncCart();
            
            // Détection de la connexion Internet (Crucial pour le GPS au Bénin)
            window.addEventListener('online', () => {
                this.isOnline = true;
                this.notify('Connexion rétablie', 'Le signal GDI est stable.', 'success');
            });
            window.addEventListener('offline', () => {
                this.isOnline = false;
                this.notify('Signal Perdu', 'Vérifiez votre connexion internet.', 'warning');
            });
        },

        async syncCart() {
            try {
                // On appelle une petite route API pour savoir combien il y a d'articles
                const response = await axios.get('/api/cart/count');
                this.cartCount = response.data.count;
            } catch (error) {
                console.log('Mode invité : Panier local activé.');
            }
        },

        notify(title, message, icon = 'success') {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                background: '#ffffff',
                customClass: { popup: 'rounded-2xl border border-slate-100 shadow-2xl' }
            });
        }
    });
});

/**
 * 2. MOTEUR D'AJOUT AU PANIER (AJAX + NOTIFICATION)
 * Empêche le rechargement de page pour une expérience fluide.
 */
window.addToCart = function(productId, productName) {
    // 1. Animation visuelle immédiate
    const btn = event.currentTarget;
    const originalContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner animate-spin"></i>';

    // 2. Requête Axios vers le serveur
    axios.post(`/cart/add/${productId}`, {
        quantity: 1
    })
    .then(response => {
        if(response.data.success) {
            // 3. Mise à jour du store global
            window.dispatchEvent(new CustomEvent('cart-updated', { 
                detail: { count: response.data.cart_count } 
            }));

            // 4. Notification Élite
            Swal.fire({
                title: 'Panier mis à jour',
                html: `Le lot de <b class="text-green-600">${productName}</b> a été sécurisé dans votre panier.`,
                icon: 'success',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
    })
    .catch(error => {
        Swal.fire('Erreur', 'Impossible d\'ajouter le produit. Vérifiez votre connexion.', 'error');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalContent;
    });
};

/**
 * 3. VALIDATEUR ANTI-FRAUDE (KYC)
 * Vérifie les numéros béninois (MTN/Moov) avant envoi.
 */
window.validateBeninPhone = function(phone) {
    const regex = /^(229)?(01|40|41|42|43|44|45|46|50|51|52|53|54|55|56|57|58|59|60|61|62|63|64|65|66|67|68|69|90|91|94|95|96|97|98|99)\d{6}$/;
    return regex.test(phone.replace(/\s/g, ''));
};

/**
 * 4. GESTION DU RÉSEAU LOGISTIQUE (SIMULATION RADAR)
 */
window.simulateTracking = function() {
    console.log("Démarrage du tracking satellite...");
    // Cette fonction peut être étendue pour animer les icônes de camions
};

/**
 * 5. INITIALISATION FANCYBOX (ZOOM PHOTO)
 * Déjà inclus dans ton layout, mais centralisé ici pour le pro.
 */
import { Fancybox } from "@fancyapps/ui";
window.Fancybox = Fancybox;

/**
 * 6. SÉCURITÉ DE DÉCONNEXION
 */
window.confirmLogout = function() {
    Swal.fire({
        title: 'Déconnexion ?',
        text: "Voulez-vous vraiment quitter le réseau AgriBénin ?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16920c',
        cancelButtonColor: '#f8fafc',
        confirmButtonText: 'Oui, me déconnecter',
        cancelButtonText: 'Annuler',
        customClass: {
            popup: 'rounded-[3rem] p-10',
            confirmButton: 'rounded-xl font-black uppercase text-xs px-8 py-3',
            cancelButton: 'rounded-xl font-black uppercase text-xs px-8 py-3 text-slate-400'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form').submit();
        }
    });
};

// Démarrage d'Alpine
Alpine.start();

console.log("==========================================");
console.log("   AGRIBENIN GÉO - SYSTEM LOADED (v4.2)   ");
console.log("==========================================");