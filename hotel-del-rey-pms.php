<?php
/*
Plugin Name: Hotel Del Rey PMS
Description: PMS para Hotel del Rey con calendario, reservas, habitaciones, clientes, productos, órdenes y vouchers.
Author: MG Informática
Version: 6.0.9
Text Domain: hotel-del-rey-pms
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Guardar constantes para evitar colisiones si por error queda otra copia del plugin.
if ( ! defined( 'HDR_PMS_PATH' ) ) {
    define( 'HDR_PMS_PATH', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'HDR_PMS_URL' ) ) {
    define( 'HDR_PMS_URL', plugin_dir_url( __FILE__ ) );
}

require_once HDR_PMS_PATH . 'includes/class-hdr-database.php';
require_once HDR_PMS_PATH . 'includes/class-hdr-admin.php';

register_activation_hook( __FILE__, array( 'HDR_PMS_Database', 'activate' ) );

// Roles y capacidades para control de accesos dentro del PMS
if ( ! function_exists( 'hdr_pms_access_activate' ) ) {
    function hdr_pms_access_activate() {
        // Capacidades
        $cap_access = 'hdr_pms_access';
        $cap_manage = 'hdr_pms_manage_access';

        // Asegurar roles PMS
        if ( ! get_role( 'hdr_admin' ) )     add_role( 'hdr_admin', 'Administrador PMS', array( 'read' => true ) );
        if ( ! get_role( 'hdr_recepcion' ) ) add_role( 'hdr_recepcion', 'Recepción', array( 'read' => true ) );
        if ( ! get_role( 'hdr_cocina' ) )    add_role( 'hdr_cocina', 'Cocina', array( 'read' => true ) );
        if ( ! get_role( 'hdr_caja' ) )      add_role( 'hdr_caja', 'Caja', array( 'read' => true ) );
        if ( ! get_role( 'hdr_limpieza' ) )  add_role( 'hdr_limpieza', 'Limpieza', array( 'read' => true ) );

        $roles = array( 'hdr_admin','hdr_recepcion','hdr_cocina','hdr_caja','hdr_limpieza' );
        foreach ( $roles as $r ) {
            $role = get_role( $r );
            if ( $role ) {
                $role->add_cap( $cap_access );
            }
        }

        // hdr_admin puede administrar accesos
        $radmin = get_role( 'hdr_admin' );
        if ( $radmin ) { $radmin->add_cap( $cap_manage ); }

        // Administrador WP también
        $wpadmin = get_role( 'administrator' );
        if ( $wpadmin ) {
            $wpadmin->add_cap( $cap_access );
            $wpadmin->add_cap( $cap_manage );
        }
    }
}
register_activation_hook( __FILE__, 'hdr_pms_access_activate' );


if ( ! function_exists( 'hdr_pms_init' ) ) {
    function hdr_pms_init() {
        new HDR_PMS_Admin();
    }
    add_action( 'plugins_loaded', 'hdr_pms_init' );
}
