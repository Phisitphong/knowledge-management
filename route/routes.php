<?php

$routes = [

    // -------------------- Static Routes --------------------
    // Static routes (หน้าแรก, login/logout)
    '/' => ['HomeController', 'index'],
    '/sarabun' => ['HomeController', 'index'],
    '/education' => ['HomeController', 'index'],
    '/printing' => ['HomeController', 'index'],
    '/share' => ['HomeController', 'share'],
    '/login' => ['HomeController', 'login'],
    '/logout' => ['HomeController', 'signout'],

    // Admin dashboard (จัดการหนังสือ, ผู้ใช้, log)
    '/dashboard' => ['AdminController', 'dashboard'],
    '/manage-books' => ['AdminController', 'manageBooks'],
    '/manage-books/add' => ['AdminController', 'addBook'],
    '/manage-books/sarabun' => ['AdminController', 'manageBooks'],
    '/manage-books/educate' => ['AdminController', 'manageBooks'],
    '/manage-books/printer' => ['AdminController', 'manageBooks'],
    '/manage-users' => ['AdminController', 'manageUsers'],
    '/manage-users/add' => ['AdminController', 'addUser'],
    '/logs-books' => ['AdminController', 'logsBooks'],
    '/logs-books/create' => ['AdminController', 'logsBooks'],
    '/logs-books/update' => ['AdminController', 'logsBooks'],
    '/logs-books/delete' => ['AdminController', 'logsBooks'],
    '/logs-users' => ['AdminController', 'logsUsers'],
    // -------------------- Dynamic Routes --------------------
    '#^/book/(\d+)$#' => ['AdminController', 'index'],
    '#^/view-pdf/([a-zA-Z0-9_\-]+)\.pdf$#' => ['AdminController', 'viewPDF'],
    '#^/download/([a-zA-Z0-9_\-]+)\.pdf$#' => ['BookController', 'downloadPDF'],

    '#^/manage-books/edit/(\d+)$#' => ['AdminController', 'editBook'],
    '#^/manage-users/edit/(\d+)$#' => ['AdminController', 'editUser'],
    '#^/manage-users/view/(\d+)$#' => ['AdminController', 'viewUser'],
    '#^/logs-books/(\d+)$#' => ['AdminController', 'dashboard'],
    '#^/logs-users/(\d+)$#' => ['AdminController', 'dashboard'],
];
