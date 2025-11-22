<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Template Class
 * Library kustom untuk memuat view dengan template Gentelella
 */
class Template {

    protected $CI;
    
    // Nama file template yang akan digunakan
    protected $template_name = 'templates/default'; // Kita akan menggunakan header/footer/sidebar terpisah

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    /**
     * Fungsi utama untuk memuat view ke dalam template (header dan footer).
     *
     * @param string $view Nama view yang akan dimuat (misal: 'admin/dashboard_view')
     * @param array $data Data yang akan dilewatkan ke semua view
     * @param boolean $return Apakah output harus dikembalikan sebagai string
     */
    public function load($view, $data = array(), $return = FALSE)
    {
        // Data yang pasti ada di template (misal: Judul Halaman)
        $data['title'] = isset($data['title']) ? $data['title'] : 'Dashboard Aplikasi';

        // 1. Load Header dan Sidebar
        // Header berisi tag <html>, <head>, CSS, dan pembuka template Gentelella.
        $this->CI->load->view('templates/header', $data); 

        // 2. Load Content / Body View
        // Konten utama halaman (misal: dashboard atau CRUD)
        $output = $this->CI->load->view($view, $data, TRUE);
        echo $output;

        // 3. Load Footer
        // Footer berisi penutup template, semua JS, dan script update modal.
        $this->CI->load->view('templates/footer', $data, $return); 
    }
}