<?php

/**
 * ----------------------------
 * Public / Static Pages
 * ----------------------------
 */
Router::get('/', [HomeController::class, 'index']);
Router::get('/sarabun', [HomeController::class, 'index']);
Router::get('/education', [HomeController::class, 'index']);
Router::get('/printing', [HomeController::class, 'index']);
Router::get('/{page:\d+}', [HomeController::class, 'index']);


Router::get('/login', [HomeController::class, 'login']);
Router::get('/logout', [HomeController::class, 'signout']);
Router::get('/share', [HomeController::class, 'share']);

/**
 * ----------------------------
 * Book & PDF (Public)
 * ----------------------------
 */
Router::get('/book/{id:\d+}', [HomeController::class, 'viewBook']);
Router::get('/view-pdf/{file}.pdf/{book_id:\d+}', [HomeController::class, 'viewPDF']);
Router::get('/download/{file}.pdf/{book_id:\d+}', [BookController::class, 'downloadPDF']);

/**
 * ----------------------------
 * Admin Dashboard (Protected)
 * ----------------------------
 */
Router::get('/dashboard', [AdminController::class, 'dashboard']);

/**
 * ----------------------------
 * Manage Books
 * ----------------------------
 * (เฉพาะเจาะจงก่อน แล้วค่อย Dynamic)
 */
Router::get('/manage-books/add', [AdminController::class, 'addBook']);
Router::get('/manage-books/edit/{id:\d+}', [AdminController::class, 'editBook']);
Router::get('/manage-books/details/{id:\d+}', [AdminController::class, 'viewBook']);

// เฉพาะหมวด
Router::get('/manage-books', [AdminController::class, 'manageBooks']);
Router::get('/manage-books/sarabun', [AdminController::class, 'manageBooks']);
Router::get('/manage-books/educate', [AdminController::class, 'manageBooks']);
Router::get('/manage-books/printer', [AdminController::class, 'manageBooks']);

/**
 * ----------------------------
 * Manage Users
 * ----------------------------
 * (เฉพาะเจาะจงก่อน)
 */
Router::get('/manage-users/add', [AdminController::class, 'addUser']);
Router::get('/manage-users/view/{id:\d+}', [AdminController::class, 'viewUser']);

// แล้วค่อย Dynamic
Router::get('/manage-users', [AdminController::class, 'manageUsers']);
Router::get('/manage-users/full', [AdminController::class, 'manageUsers']);
Router::get('/manage-users/limit', [AdminController::class, 'manageUsers']);
Router::get('/manage-users/available', [AdminController::class, 'manageUsers']);
Router::get('/manage-users/suspended', [AdminController::class, 'manageUsers']);
Router::get('/manage-users/edit/{id:\d+}', [AdminController::class, 'editUser']);
Router::get('/manage-users/{page:\d+}', [AdminController::class, 'manageUsers']);

/**
 * ----------------------------
 * Logs
 * ----------------------------
 */
Router::get('/logs-books', [AdminController::class, 'logsBooks']);
Router::get('/logs-books/{page:\d+}', [AdminController::class, 'logsBooks']);

Router::get('/logs-users', [AdminController::class, 'logsUsers']);
Router::get('/logs-users/{page:\d+}', [AdminController::class, 'logsAuth']);

Router::get('/logs-auth', [AdminController::class, 'logsAuth']);
Router::get('/logs-auth/{page:\d+}', [AdminController::class, 'logsAuth']);
