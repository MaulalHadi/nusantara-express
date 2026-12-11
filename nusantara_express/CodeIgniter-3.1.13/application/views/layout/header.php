<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= html_escape($title) ?> | Nusantara Express</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<nav class="navbar navbar-dark bg-danger mb-4"><div class="container">
  <a class="navbar-brand" href="<?= site_url('paket') ?>">Nusantara Express</a>
  <div class="navbar-nav flex-row gap-3">
    <a class="nav-link" href="<?= site_url('paket') ?>">Paket</a>
    <a class="nav-link" href="<?= site_url('paket/create') ?>">Tambah</a>
    <a class="nav-link" href="<?= site_url('ongkir') ?>">Cek Ongkir</a>
  </div></div></nav>
<div class="container">
<?php if ($this->session->flashdata('ok')): ?>
  <div class="alert alert-success"><?= html_escape($this->session->flashdata('ok')) ?></div>
<?php endif; ?>
