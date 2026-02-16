import axios from 'axios';
window.axios = axios;

// Configuration pour les requêtes AJAX
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * RÉCUPÉRATION DU JETON CSRF
 * C'est indispensable pour éviter l'erreur 419 quand tu ajoutes un produit au panier
 */
let token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('Erreur GDI : Jeton CSRF non trouvé. Les paiements et le panier risquent de ne pas fonctionner.');
}

/**
 * CONFIGURATION SWEETALERT2 GLOBALE
 * Pour que tu puisses appeler des notifications partout dans ton projet
 */
import Swal from 'sweetalert2';
window.Swal = Swal;

/**
 * LOGIQUE NATIONALE DE TRAÇABILITÉ (Exemple pour ta soutenance)
 */
console.log("Système AgriBénin Géo : Moteur Axios prêt pour le réseau GDI.");