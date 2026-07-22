<?php
defined( 'ABSPATH' ) || exit;

// ── AJAX Handlers ─────────────────────────────────────────────────────────────
// Register handlers here. Both logged-in (wp_ajax_) and public (wp_ajax_nopriv_) hooks.
//
// Pattern:
//   add_action( 'wp_ajax_dgs_my_action',        'dgs_my_action_handler' );
//   add_action( 'wp_ajax_nopriv_dgs_my_action', 'dgs_my_action_handler' );
//
//   function dgs_my_action_handler() {
//       check_ajax_referer( 'dgs_nonce', 'nonce' );
//       // ... do work ...
//       wp_send_json_success( [ 'html' => $output ] );
//   }
//
// The JS side uses:
//   fetch(DGS.ajaxUrl, { method:'POST', body: new URLSearchParams({ action:'dgs_my_action', nonce: DGS.nonce }) })
//     .then(r => r.json()).then(data => { if(data.success){ ... } });
