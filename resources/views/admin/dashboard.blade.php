
<!DOCTYPE html>
<html lang="id" style="overflow-y: scroll;">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Dashboard Admin - Petani Cerdas</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #f8fafc;
    color: #1e293b;
    font-size: 14px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
}

/* NAVBAR (Konsisten dengan Petani & Penyuluh) */
.navbar {
    width: 100%;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 0;
    z-index: 30;
}

.navbar-inner {
    max-width: 80rem;
    margin: 0 auto;
    padding: 0 32px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    text-decoration: none;
    min-width: 0;
}

.brand-logo {
    width: 40px;
    height: 40px;
    object-fit: contain;
    display: block;
    flex-shrink: 0;
}

.brand-text {
    min-width: 0;
}

.brand-title {
    display: flex;
    align-items: center;
    gap: 4px;
    letter-spacing: -0.025em;
    line-height: 1.5;
}

.brand-petani {
    font-weight: 700;
    color: #0f172a;
    font-size: 16px;
}

.brand-cerdas {
    font-weight: 700;
    color: #059669;
    font-size: 16px;
}

.brand-text span.brand-subtitle {
    display: block;
    color: #64748b;
    font-size: 11px;
    margin-top: -2px;
    line-height: 1.4;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 4px;
}

.nav-menu a {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    padding: 8px 12px;
    border-radius: 8px;
    white-space: nowrap;
    transition: color 0.15s ease, background-color 0.15s ease;
}

.nav-menu a svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

.nav-menu a:hover {
    background: #f8fafc;
    color: #0f172a;
}

.nav-menu a.active {
    background: #ecfdf5;
    color: #047857;
}

.mobile-nav {
    display: none;
    border-top: 1px solid #f1f5f9;
    padding: 8px 16px;
    background: rgba(248, 250, 252, 0.7);
    font-size: 11px;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    gap: 6px;
    align-items: center;
    justify-content: center;
}

.mobile-nav a {
    padding: 5px 10px;
    border-radius: 6px;
    white-space: nowrap;
    flex-shrink: 0;
    text-decoration: none;
    color: #475569;
    font-weight: 500;
}

.mobile-nav a.active {
    background: #d1fae5;
    color: #047857;
    font-weight: 600;
}

/* ADMIN */
.admin {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.notif-btn {
    position: relative;
    padding: 8px;
    color: #64748b;
    background: transparent;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: color 0.15s ease, background-color 0.15s ease;
}

.notif-btn:hover {
    color: #334155;
    background: #f1f5f9;
}

.notif-dot {
    position: absolute;
    top: 6px;
    right: 6px;
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background: #10b981;
}

.notif-wrapper {
    position: relative;
}

.notif-badge-count {
    position: absolute;
    top: -2px;
    right: -2px;
    min-width: 16px;
    height: 16px;
    padding: 0 4px;
    border-radius: 9999px;
    background: #059669;
    color: #ffffff;
    font-size: 9px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 2px #ffffff;
}

.notif-badge-count.hidden,
.notif-header-unread.hidden,
.notif-mark-all.hidden,
.notif-item-dot.hidden,
.notif-item.hidden,
.notif-empty.hidden,
.notif-dropdown.hidden {
    display: none;
}

.notif-dropdown {
    position: absolute;
    right: 0;
    top: calc(100% + 8px);
    width: 380px;
    max-width: calc(100vw - 24px);
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 20px 40px -12px rgba(15, 23, 42, 0.18);
    z-index: 60;
    overflow: hidden;
}

.notif-dropdown-header {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.notif-dropdown-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    color: #0f172a;
}

.notif-header-unread {
    display: inline-flex;
    padding: 2px 8px;
    border-radius: 9999px;
    background: #d1fae5;
    color: #047857;
    font-size: 10px;
    font-weight: 700;
}

.notif-mark-all {
    border: none;
    background: transparent;
    color: #047857;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}

.notif-mark-all:hover {
    text-decoration: underline;
}

.notif-tabs {
    padding: 8px 16px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 6px;
    background: #ffffff;
}

.notif-tab {
    border: none;
    background: transparent;
    color: #64748b;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}

.notif-tab.active {
    background: #ecfdf5;
    color: #047857;
}

.notif-list {
    max-height: 320px;
    overflow-y: auto;
}

.notif-item {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    transition: background-color 0.15s ease;
    background: #ffffff;
}

.notif-item:last-child {
    border-bottom: none;
}

.notif-item.unread {
    background: rgba(236, 253, 245, 0.55);
}

.notif-item:hover {
    background: #f8fafc;
}

.notif-item.unread:hover {
    background: rgba(236, 253, 245, 0.9);
}

.notif-item-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.notif-item-icon {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 2px;
    background: #d1fae5;
    color: #047857;
}

.notif-item-icon.type-user { background: #e0f2fe; color: #0369a1; }
.notif-item-icon.type-panen { background: #fef3c7; color: #b45309; }
.notif-item-icon.type-paket { background: #fef3c7; color: #b45309; }
.notif-item-icon.type-paket_urgent { background: #fee2e2; color: #b91c1c; }

.notif-item-body {
    flex: 1;
    min-width: 0;
}

.notif-item-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 4px;
}

.notif-item-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 5px;
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.notif-item-badge.type-user { background: #f0f9ff; color: #0369a1; border-color: #bae6fd; }
.notif-item-badge.type-panen { background: #fffbeb; color: #b45309; border-color: #fde68a; }
.notif-item-badge.type-paket { background: #fffbeb; color: #b45309; border-color: #fde68a; }
.notif-item-badge.type-paket_urgent { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

.notif-item-time {
    font-size: 10px;
    color: #94a3b8;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.notif-item-dot {
    width: 7px;
    height: 7px;
    border-radius: 9999px;
    background: #10b981;
    display: inline-block;
}

.notif-item-title {
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    line-height: 1.35;
}

.notif-item.unread .notif-item-title {
    font-weight: 700;
    color: #0f172a;
}

.notif-item-message {
    font-size: 11px;
    color: #64748b;
    margin-top: 2px;
    line-height: 1.45;
}

.notif-read-btn {
    margin-top: 6px;
    border: none;
    background: transparent;
    color: #047857;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    padding: 0;
}

.notif-read-btn:hover {
    text-decoration: underline;
}

.notif-empty {
    padding: 28px 20px;
    text-align: center;
}

.notif-empty strong {
    display: block;
    font-size: 12px;
    color: #475569;
}

.notif-empty span {
    display: block;
    font-size: 11px;
    color: #94a3b8;
    margin-top: 4px;
}

.notif-dropdown-footer {
    padding: 10px 16px;
    border-top: 1px solid #f1f5f9;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11px;
}

.notif-dropdown-footer a {
    text-decoration: none;
    font-weight: 600;
    color: #475569;
}

.notif-dropdown-footer a.primary {
    color: #047857;
}

@media (max-width: 639px) {
    .notif-dropdown {
        position: fixed;
        left: 12px;
        right: 12px;
        top: 64px;
        width: auto;
        max-width: none;
    }
}

.admin-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-left: 10px;
    border-left: 1px solid #e2e8f0;
}

.admin-avatar {
    width: 36px;
    height: 36px;
    border: 1px solid #6ee7b7;
    background: #d1fae5;
    color: #065f46;
    border-radius: 9999px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    flex-shrink: 0;
}

.admin-info {
    display: flex;
    flex-direction: column;
    text-align: left;
}

.admin-info strong {
    font-size: 12px;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.25;
    max-width: 150px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.admin-info .role-badge {
    display: inline-block;
    width: fit-content;
    margin-top: 2px;
    padding: 2px 6px;
    border-radius: 4px;
    background: #ecfdf5;
    color: #047857;
    font-size: 10px;
    font-weight: 600;
    line-height: 1.2;
}

/* TOMBOL KELUAR */
.logout {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #dc2626;
    border: 1px solid #fecaca;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
    margin-left: 4px;
    background: #fef2f2;
    cursor: pointer;
    font-family: inherit;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    transition: all 0.15s ease;
}

.logout:hover {
    background: #dc2626;
    color: #ffffff;
    border-color: #dc2626;
}

.logout:active {
    background: #b91c1c;
    color: #ffffff;
    border-color: #b91c1c;
}

.logout:focus-visible {
    outline: 2px solid #ef4444;
    outline-offset: 2px;
}

/* CONTAINER */
.container {
    width: 100%;
    max-width: 80rem;
    margin: 0 auto;
    padding: 24px 32px;
    flex: 1;
}

/* HERO (Konsisten dengan Petani & Penyuluh) */
@keyframes pulseDot {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.hero {
    width: 100%;
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    background: linear-gradient(to right, #0F8A3C, #16A34A);
    color: #ffffff;
    padding: 32px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
}

.hero-watermark {
    position: absolute;
    right: 24px;
    top: 50%;
    transform: translateY(-50%);
    width: 176px;
    height: 176px;
    color: rgba(255, 255, 255, 0.1);
    pointer-events: none;
}

.hero-inner {
    position: relative;
    z-index: 10;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.hero-content {
    max-width: 42rem;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
}

.access-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 9999px;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 500;
    color: #ffffff;
}

.hero h1 {
    font-size: 30px;
    line-height: 1.2;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: #ffffff;
    margin: 0;
}

.hero p {
    font-size: 14px;
    line-height: 1.625;
    color: #ecfdf5;
    margin: 0;
}

.iot-status {
    align-self: center;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 12px 16px;
    border-radius: 12px;
    flex-shrink: 0;
}

.iot-status-label {
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #d1fae5;
    font-weight: 600;
    margin: 0;
}

.iot-status-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 4px;
}

.iot-pulse-dot {
    width: 10px;
    height: 10px;
    border-radius: 9999px;
    background: #6ee7b7;
    animation: pulseDot 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    flex-shrink: 0;
}

.iot-status strong {
    font-size: 14px;
    font-weight: 600;
    color: #ffffff;
    white-space: nowrap;
}

/* KOTAK KONTEN */
.content-box {
    width: 100%;
    max-width: none;
    margin-top: 28px;
    background: white;
    border: 1px solid #e8eef4;
    border-radius: 15px;
    padding: 32px;
}

.content-box h2 {
    font-size: 18px;
    color: #26364b;
    font-weight: 700;
    margin-bottom: 8px;
}

.description {
    font-size: 13px;
    color: #8492a2;
    line-height: 1.6;
    margin-bottom: 22px;
}

/* HALAMAN PENGGUNA */
.management-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 22px;
}

.management-header p {
    font-size: 13px;
    color: #8492a2;
    line-height: 1.6;
}

.add-button {
    border: none;
    border-radius: 7px;
    background: #12a653;
    color: white;
    padding: 12px 17px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
}

.add-button:hover {
    background: #078441;
}

.table-container {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

thead {
    background: #f8fafc;
}

th {
    height: 45px;
    text-align: left;
    padding: 0 18px;
    color: #8b9bad;
    font-size: 12px;
    font-weight: 700;
    border-top: 1px solid #f0f3f6;
    border-bottom: 1px solid #edf1f5;
}

td {
    height: 65px;
    padding: 10px 18px;
    border-bottom: 1px solid #f0f3f6;
    color: #34445a;
    font-size: 13px;
}

tbody tr:last-child td {
    border-bottom: none;
}

.user {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.user strong {
    font-size: 13px;
    color: #29394e;
}

.user small {
    font-size: 11px;
    color: #91a1b2;
}

.package-select {
    border: 1px solid #e4eaf0;
    border-radius: 5px;
    padding: 8px;
    color: #34445a;
    font-size: 12px;
    background: white;
    font-family: inherit;
    min-width: 150px;
}

.status {
    display: inline-block;
    background: #d8f8e6;
    color: #07964b;
    border-radius: 5px;
    padding: 5px 10px;
    font-size: 11px;
    font-weight: 600;
}

.status.inactive {
    background: #fee2e2;
    color: #dc2626;
}

.alert-banner {
    padding: 12px 16px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.alert-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
}

.alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(2px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    z-index: 999;
}

.modal-overlay.active {
    display: flex;
}

.modal-card {
    background: #ffffff;
    border: none;
    border-radius: 15px;
    width: 100%;
    max-width: 480px;
    max-height: 92vh;
    overflow-y: auto;
    padding: 26px 28px;
    box-shadow: 0 22px 45px -12px rgba(15, 23, 42, 0.2);
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
}

.modal-header h3 {
    font-size: 17px;
    font-weight: 700;
    color: #26364b;
    margin-bottom: 4px;
}

.modal-header p {
    font-size: 12px;
    color: #8492a2;
    line-height: 1.5;
}

.modal-close {
    border: none;
    background: #f1f5f9;
    color: #53647a;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    flex-shrink: 0;
}

.modal-close:hover {
    background: #e2e8f0;
    color: #26364b;
}

.form-group select {
    width: 100%;
    height: 42px;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    padding: 0 13px;
    font-family: inherit;
    font-size: 13px;
    color: #34445a;
    outline: none;
    background: white;
}

.form-group select:focus {
    border-color: #12a653;
    box-shadow: 0 0 0 3px #12a65315;
}

.form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.password-wrapper {
    position: relative;
}

.password-wrapper input {
    padding-right: 42px;
}

.toggle-password-btn {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #64748b;
    cursor: pointer;
    padding: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.toggle-password-btn:hover {
    color: #12a653;
}

.field-hint {
    display: block;
    font-size: 11px;
    color: #8492a2;
    margin-top: 5px;
}

.modal-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
}

.cancel-button {
    height: 42px;
    padding: 0 18px;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    background: #ffffff;
    color: #53647a;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.cancel-button:hover {
    background: #f8fafc;
}

.modal-actions .save-button {
    width: auto;
    height: 42px;
    padding: 0 20px;
}

@media (max-width: 520px) {
    .form-row-2 {
        grid-template-columns: 1fr;
        gap: 0;
    }
}

.text-right {
    text-align: right;
}

.delete {
    border: none;
    background: transparent;
    color: #f04444;
    font-family: inherit;
    font-size: 12px;
    cursor: pointer;
}

.internal {
    color: #91a0b1;
    font-size: 12px;
}

.main-account {
    color: #8393a5;
    font-size: 12px;
}

/* HALAMAN HARDWARE */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 12px;
    color: #34445a;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    height: 42px;
    border: 1px solid #dce5ee;
    border-radius: 7px;
    padding: 0 13px;
    font-family: inherit;
    font-size: 13px;
    color: #34445a;
    outline: none;
    background: white;
}

.form-group input:focus {
    border-color: #12a653;
    box-shadow: 0 0 0 3px #12a65315;
}

.form-group input::placeholder {
    color: #a0adba;
}

.calibration {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.save-button {
    width: 100%;
    height: 44px;
    border: none;
    border-radius: 7px;
    background: #12a653;
    color: white;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.save-button:hover {
    background: #078441;
}

/* HALAMAN PESAN PROBLEM IOT */
.problem-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding-bottom: 18px;
    border-bottom: 1px solid #f1f5f9;
    margin-bottom: 20px;
}

.problem-stats {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
}

.problem-stat-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 600;
    background: #f1f5f9;
    color: #475569;
}

.problem-stat-pill.pending {
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #b45309;
}

.problem-stat-pill.processing {
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    color: #0369a1;
}

.problem-stat-pill.done {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #047857;
}

.problem-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.problem-filter-btn {
    border: none;
    border-radius: 8px;
    padding: 7px 12px;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    background: #f1f5f9;
    color: #475569;
    cursor: pointer;
}

.problem-filter-btn.active {
    background: #059669;
    color: #ffffff;
}

.problem-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.problem-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.problem-card.hidden {
    display: none;
}

.problem-card-top {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}

.problem-card-title {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}

.problem-card-title strong {
    font-size: 13px;
    color: #0f172a;
}

.problem-status-badge {
    display: inline-flex;
    padding: 3px 9px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 700;
    border: 1px solid transparent;
}

.problem-status-badge.Menunggu {
    background: #fffbeb;
    color: #b45309;
    border-color: #fde68a;
}

.problem-status-badge.Diproses {
    background: #f0f9ff;
    color: #0369a1;
    border-color: #bae6fd;
}

.problem-status-badge.Selesai {
    background: #ecfdf5;
    color: #047857;
    border-color: #a7f3d0;
}

.problem-meta {
    font-size: 12px;
    color: #64748b;
    margin-top: 4px;
}

.problem-time {
    font-size: 11px;
    color: #94a3b8;
}

.problem-message {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 12.5px;
    color: #334155;
    line-height: 1.55;
    white-space: pre-line;
}

.problem-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 10px;
    padding-top: 10px;
    border-top: 1px solid #e2e8f0;
}

.problem-update-form {
    flex: 1;
    min-width: 260px;
    display: grid;
    grid-template-columns: 150px 1fr auto;
    gap: 10px;
    align-items: end;
}

.problem-field label {
    display: block;
    font-size: 11px;
    font-weight: 600;
    color: #475569;
    margin-bottom: 4px;
}

.problem-field select,
.problem-field input {
    width: 100%;
    height: 36px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 0 10px;
    font-size: 12px;
    font-family: inherit;
    color: #1e293b;
    background: #ffffff;
}

.problem-save-btn {
    height: 36px;
    padding: 0 14px;
    border: none;
    border-radius: 8px;
    background: #059669;
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
}

.problem-save-btn:hover {
    background: #047857;
}

.problem-delete-btn {
    height: 36px;
    padding: 0 14px;
    border: 1px solid #fecaca;
    border-radius: 8px;
    background: #fef2f2;
    color: #dc2626;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
}

.problem-delete-btn:hover {
    background: #dc2626;
    color: #ffffff;
}

.problem-empty {
    padding: 36px 20px;
    text-align: center;
    color: #94a3b8;
    font-size: 13px;
}

@media (max-width: 720px) {
    .problem-update-form {
        grid-template-columns: 1fr;
    }
}

/* FOOTER */
.footer {
    width: 100%;
    max-width: 80rem;
    margin: 40px auto 0;
    padding: 16px 32px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #64748b;
    font-size: 12px;
}

/* RESPONSIVE */
@media (max-width: 1180px) {
    .navbar-inner {
        padding: 0 20px;
    }

    .nav-menu a {
        padding: 8px 10px;
    }
}

@media (max-width: 1023px) {
    .navbar-inner {
        padding: 0 24px;
    }

    .nav-menu {
        display: none;
    }

    .mobile-nav {
        display: flex;
    }

    .container {
        padding: 24px;
    }

    .footer {
        padding: 16px 24px;
    }
}

@media (max-width: 767px) {
    .hero-inner {
        flex-direction: column;
        align-items: flex-start;
    }

    .iot-status {
        align-self: flex-start;
    }

    .problem-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .problem-delete-btn {
        width: 100%;
    }
}

@media (max-width: 639px) {
    .navbar-inner {
        padding: 0 14px;
    }

    .mobile-nav {
        justify-content: flex-start;
        padding: 8px 14px;
    }

    .admin-info {
        display: none;
    }

    .brand {
        gap: 8px;
    }

    .brand-logo {
        width: 34px;
        height: 34px;
    }

    .brand-petani,
    .brand-cerdas {
        font-size: 14px;
    }

    .brand-text span.brand-subtitle {
        font-size: 10px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 140px;
    }

    .admin {
        gap: 6px;
    }

    .notif-btn {
        padding: 6px;
    }

    .admin-profile {
        padding-left: 8px;
        gap: 6px;
    }

    .admin-avatar {
        width: 32px;
        height: 32px;
        font-size: 11px;
    }

    .logout {
        padding: 6px 10px;
        margin-left: 2px;
        font-size: 11px;
    }

    .container {
        padding: 14px;
    }

    .hero {
        padding: 20px;
    }

    .hero-watermark {
        display: none;
    }

    .hero h1 {
        font-size: 22px;
    }

    .hero p {
        font-size: 13px;
    }

    .content-box {
        padding: 16px;
    }

    .modal-card {
        padding: 20px 18px;
    }

    .calibration {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .management-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .add-button {
        width: 100%;
    }

    .problem-card {
        padding: 14px;
    }

    .database-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }

    .footer {
        flex-direction: column;
        gap: 8px;
        padding: 16px;
        margin-top: 28px;
        text-align: center;
    }
}
</style>
</head>

<body>

@php
    $halaman = request('halaman', 'pengguna');
    $adminNama = Auth::user()->name ?? 'Admin Sistem';
    $adminInisial = collect(explode(' ', $adminNama))
        ->filter()
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<!-- NAVBAR -->
<header class="navbar">
    <div class="navbar-inner">

        <a href="{{ route('admin.dashboard') }}" class="brand">
            <img
                src="{{ asset('images/logo-petani-cerdas.png') }}"
                alt="Logo Petani Cerdas"
                class="brand-logo"
            >

            <div class="brand-text">
                <div class="brand-title">
                    <span class="brand-petani">PETANI</span>
                    <span class="brand-cerdas">CERDAS</span>
                </div>
                <span class="brand-subtitle">Sistem Monitoring & Kontrol IoT</span>
            </div>
        </a>

        <nav class="nav-menu">
            <a href="?halaman=pengguna"
               class="{{ $halaman === 'pengguna' ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Pengguna &amp; Langganan
            </a>

            <a href="?halaman=hardware"
               class="{{ $halaman === 'hardware' ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                </svg>
                Hardware IoT
            </a>

            <a href="?halaman=log"
               class="{{ $halaman === 'log' ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                Pesan Problem IoT
            </a>
        </nav>

        <div class="admin">
            @php
                $adminNotifItems = $roleNotifications ?? [];
                $adminNotifUnread = (int) ($unreadNotificationCount ?? 0);
            @endphp
            <div class="notif-wrapper" id="adminNotifWrapper">
                <button
                    type="button"
                    class="notif-btn"
                    id="adminNotifButton"
                    onclick="toggleAdminNotifications()"
                    aria-expanded="false"
                    aria-controls="adminDashboardNotifDropdown"
                    title="Notifikasi"
                >
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span id="adminNotifBadge" class="notif-badge-count {{ $adminNotifUnread > 0 ? '' : 'hidden' }}">
                        {{ $adminNotifUnread > 9 ? '9+' : $adminNotifUnread }}
                    </span>
                </button>

                <div id="adminDashboardNotifDropdown" class="notif-dropdown hidden">
                    <div class="notif-dropdown-header">
                        <div class="notif-dropdown-title">
                            <span>Notifikasi</span>
                            <span id="adminNotifHeaderUnread" class="notif-header-unread {{ $adminNotifUnread > 0 ? '' : 'hidden' }}">
                                {{ $adminNotifUnread }} baru
                            </span>
                        </div>
                        <button
                            type="button"
                            id="adminMarkAllNotifBtn"
                            class="notif-mark-all {{ $adminNotifUnread > 0 ? '' : 'hidden' }}"
                            onclick="markAllAdminNotificationsRead()"
                        >
                            Tandai semua dibaca
                        </button>
                    </div>

                    <div class="notif-tabs">
                        <button type="button" id="adminTabAll" class="notif-tab active" onclick="filterAdminNotifications('all')">
                            Semua ({{ count($adminNotifItems) }})
                        </button>
                        <button type="button" id="adminTabUnread" class="notif-tab" onclick="filterAdminNotifications('unread')">
                            Belum Dibaca (<span id="adminTabUnreadCount">{{ $adminNotifUnread }}</span>)
                        </button>
                    </div>

                    <div id="adminNotifList" class="notif-list">
                        @foreach($adminNotifItems as $item)
                            @php
                                $isUnread = ! ($item['is_read'] ?? false);
                                $type = $item['type'] ?? 'user';
                            @endphp
                            <div
                                class="notif-item {{ $isUnread ? 'unread' : '' }}"
                                data-notif-key="{{ $item['key'] }}"
                                data-notif-read="{{ $isUnread ? 'false' : 'true' }}"
                                data-notif-url="{{ $item['url'] }}"
                                onclick="openAdminNotification(this)"
                            >
                                <div class="notif-item-row">
                                    <div class="notif-item-icon type-{{ $type }}">
                                        @if($type === 'user')
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                        @elseif($type === 'paket_urgent' || $type === 'paket')
                                            <svg width="15" height="15" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                        @else
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="notif-item-body">
                                        <div class="notif-item-meta">
                                            <span class="notif-item-badge type-{{ $type }}">{{ $item['badge'] ?? 'Info' }}</span>
                                            <span class="notif-item-time">
                                                <span>{{ $item['time'] ?? '' }}</span>
                                                <span class="notif-item-dot {{ $isUnread ? '' : 'hidden' }}"></span>
                                            </span>
                                        </div>
                                        <p class="notif-item-title">{{ $item['title'] }}</p>
                                        <p class="notif-item-message">{{ $item['message'] }}</p>
                                        @if($isUnread)
                                            <button
                                                type="button"
                                                class="notif-read-btn"
                                                onclick="event.stopPropagation(); markSingleAdminNotificationRead(this.closest('.notif-item'))"
                                            >
                                                Tandai dibaca
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div id="adminNotifEmptyState" class="notif-empty {{ count($adminNotifItems) > 0 ? 'hidden' : '' }}">
                            <strong>Tidak ada notifikasi</strong>
                            <span>Semua aktivitas pengguna dan sistem sudah terbaca.</span>
                        </div>
                    </div>

                    <div class="notif-dropdown-footer">
                        <a href="?halaman=pengguna">Kelola Pengguna</a>
                        <a href="?halaman=log" class="primary">Pesan Problem IoT →</a>
                    </div>
                </div>
            </div>

            <div class="admin-profile">
                <div class="admin-avatar">{{ $adminInisial ?: 'AS' }}</div>

                <div class="admin-info">
                    <strong>{{ $adminNama }}</strong>
                    <span class="role-badge">Administrator</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" style="margin-left: 2px;">
                @csrf

                <button type="submit" class="logout">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>

    </div>

    <!-- Menu Navigasi Mobile -->
    <nav class="mobile-nav">
        <a href="?halaman=pengguna" class="{{ $halaman === 'pengguna' ? 'active' : '' }}">Pengguna &amp; Langganan</a>
        <a href="?halaman=hardware" class="{{ $halaman === 'hardware' ? 'active' : '' }}">Hardware IoT</a>
        <a href="?halaman=log" class="{{ $halaman === 'log' ? 'active' : '' }}">Pesan Problem IoT</a>
    </nav>
</header>


<!-- KONTEN UTAMA -->
<main class="container">

    <!-- HERO -->
    <section class="hero">
        <svg class="hero-watermark" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66l.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
        </svg>

        <div class="hero-inner">
            <div class="hero-content">
                <span class="access-label">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Hak Akses: Administrator Sistem
                </span>

                <h1>Panel Kontrol Admin Sistem</h1>

                <p>
                    Kelola akun pengguna, verifikasi paket langganan petani,
                    konfigurasi perangkat keras IoT, dan basis data.
                </p>
            </div>

            <div class="iot-status">
                <span class="iot-status-label">Status Perangkat IoT</span>
                <div class="iot-status-row">
                    <span class="iot-pulse-dot"></span>
                    <strong>ESP8622</strong>
                </div>
            </div>
        </div>
    </section>


    <!-- HALAMAN 1: PENGGUNA -->
    @if($halaman === 'pengguna')

    <section class="content-box">

        @if(session('success'))
            <div class="alert-banner alert-success">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-banner alert-error">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="management-header">

            <div>
                <h2>Manajemen Akun Pengguna & Verifikasi Langganan</h2>

                <p>
                    Kelola hak akses akun Petani, Penyuluh Pertanian,
                    serta atur paket langganan aktif petani.
                </p>
            </div>

            <button type="button" class="add-button" onclick="openAddAccountModal()">
                ♙ &nbsp; Tambah Akun Baru
            </button>

        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>NAMA & USERNAME</th>
                        <th>PERAN (ROLE)</th>
                        <th>PAKET LANGGANAN</th>
                        <th>STATUS AKUN</th>
                        <th class="text-right">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $daftarPengguna = $users ?? \App\Models\User::orderBy('id')->get();
                    @endphp

                    @forelse($daftarPengguna as $user)
                        @php
                            $roleLabel = match ($user->role) {
                                'admin' => 'admin',
                                'penyuluh' => 'Penyuluh Pertanian',
                                default => 'Petani Mandiri',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="user">
                                    <strong>{{ $user->name }}</strong>
                                    <small>
                                        user: {{ $user->username }}
                                    </small>
                                </div>
                            </td>

                            <td>{{ $roleLabel }}</td>

                            <td>
                                @if($user->role === 'petani')
                                    <form action="{{ route('admin.users.update-plan', $user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="plan" class="package-select" onchange="this.form.submit()">
                                            <option value="free" {{ $user->plan === 'free' ? 'selected' : '' }}>Gratis (Trial)</option>
                                            <option value="basic" {{ $user->plan === 'basic' ? 'selected' : '' }}>Premium Basic</option>
                                            <option value="iot" {{ $user->plan === 'iot' ? 'selected' : '' }}>Premium IoT</option>
                                        </select>
                                    </form>
                                @else
                                    <span class="internal">Akses Internal</span>
                                @endif
                            </td>

                            <td>
                                <span class="status {{ $user->status !== 'Aktif' ? 'inactive' : '' }}">
                                    {{ $user->status }}
                                </span>
                            </td>

                            <td class="text-right">
                                @if($user->id === Auth::id())
                                    <span class="main-account">Utama</span>
                                @else
                                    <form
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->name) }}?')"
                                        style="display: inline;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #8492a2; padding: 28px;">
                                Belum ada akun pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    <!-- HALAMAN 2: HARDWARE -->
    @elseif($halaman === 'hardware')

    <section class="content-box">

        <h2>Konfigurasi Perangkat & Kalibrasi Sensor IoT</h2>

        <p class="description">
            Registrasi ID perangkat Arduino Uno dan
            kalibrasi batas nilai sensor FC-28.
        </p>

        <form action="#" method="POST">
            @csrf

            <div class="form-group">

                <label for="device_id">
                    ID Perangkat Mikrokontroler
                </label>

                <input
                    type="text"
                    id="device_id"
                    name="device_id"
                    value="IOT-MIL-001"
                    placeholder="Masukkan ID perangkat"
                >

            </div>

            <div class="form-group">

                <label for="ip_address">
                    Alamat IP Lokal Arduino Uno
                </label>

                <input
                    type="text"
                    id="ip_address"
                    name="ip_address"
                    value="192.168.1.105"
                    placeholder="Contoh: 192.168.1.105"
                >

            </div>

            <div class="calibration">

                <div class="form-group">

                    <label for="dry_value">
                        Kalibrasi Kering (%)
                    </label>

                    <input
                        type="number"
                        id="dry_value"
                        name="dry_value"
                        value="50"
                    >

                </div>

                <div class="form-group">

                    <label for="ideal_value">
                        Kalibrasi Ideal (%)
                    </label>

                    <input
                        type="number"
                        id="ideal_value"
                        name="ideal_value"
                        value="75"
                    >

                </div>

            </div>

            <button type="submit" class="save-button">
                Simpan Konfigurasi Perangkat
            </button>

        </form>

    </section>


    <!-- HALAMAN 3: PESAN PROBLEM IOT DARI PETANI -->
    @elseif($halaman === 'log')

    @php
        $problems = $iotProblems ?? (\Illuminate\Support\Facades\Schema::hasTable('iot_problems')
            ? \App\Models\IotProblem::with('user')->latest('created_at')->get()
            : collect());
        $menungguCount = $problems->where('status', 'Menunggu')->count();
        $diprosesCount = $problems->where('status', 'Diproses')->count();
        $selesaiCount = $problems->where('status', 'Selesai')->count();
    @endphp

    <section class="content-box">

        @if(session('success'))
            <div class="alert-banner alert-success">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-banner alert-error">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="problem-header">
            <div>
                <h2>Pesan Problem IoT dari Petani</h2>
                <p class="description" style="margin-bottom: 0;">
                    Terima laporan kendala sensor, mikrokontroler, relay, maupun jaringan IoT dari petani dan kirimkan tanggapan penanganan.
                </p>
                <div class="problem-stats">
                    <span class="problem-stat-pill">Total: {{ $problems->count() }}</span>
                    <span class="problem-stat-pill pending">Menunggu: {{ $menungguCount }}</span>
                    <span class="problem-stat-pill processing">Diproses: {{ $diprosesCount }}</span>
                    <span class="problem-stat-pill done">Selesai: {{ $selesaiCount }}</span>
                </div>
            </div>

            <div class="problem-filters">
                <button type="button" class="problem-filter-btn active" onclick="filterDashboardProblems('Semua', this)">Semua</button>
                <button type="button" class="problem-filter-btn" onclick="filterDashboardProblems('Menunggu', this)">Menunggu</button>
                <button type="button" class="problem-filter-btn" onclick="filterDashboardProblems('Diproses', this)">Diproses</button>
                <button type="button" class="problem-filter-btn" onclick="filterDashboardProblems('Selesai', this)">Selesai</button>
            </div>
        </div>

        <div id="dashboardProblemList" class="problem-list">
            @forelse($problems as $problem)
                <div class="problem-card" data-status="{{ $problem->status }}">
                    <div class="problem-card-top">
                        <div>
                            <div class="problem-card-title">
                                <span class="problem-status-badge {{ $problem->status }}">{{ $problem->status }}</span>
                                <strong>{{ $problem->kategori }}</strong>
                            </div>
                            <p class="problem-meta">
                                Dari: <strong>{{ $problem->user->name ?? 'Petani' }}</strong>
                                ({{ $problem->user->email ?? $problem->user->username ?? '-' }})
                                &bull; Perangkat: <strong>{{ $problem->perangkat ?? '-' }}</strong>
                                &bull; Lahan: <strong>{{ $problem->lokasi_lahan ?? '-' }}</strong>
                            </p>
                        </div>
                        <span class="problem-time">
                            {{ $problem->created_at?->format('d M Y, H:i') }} ({{ $problem->created_at?->diffForHumans() }})
                        </span>
                    </div>

                    <div class="problem-message">{{ $problem->pesan }}</div>

                    <div class="problem-actions">
                        <form method="POST" action="{{ route('admin.iot-problems.update', $problem) }}" class="problem-update-form">
                            @csrf
                            @method('PATCH')

                            <div class="problem-field">
                                <label>Status Penanganan</label>
                                <select name="status">
                                    <option value="Menunggu" {{ $problem->status === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="Diproses" {{ $problem->status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="Selesai" {{ $problem->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>

                            <div class="problem-field">
                                <label>Catatan / Tanggapan Admin</label>
                                <input
                                    type="text"
                                    name="catatan_admin"
                                    value="{{ $problem->catatan_admin }}"
                                    placeholder="Tulis tanggapan atau langkah perbaikan untuk petani..."
                                >
                            </div>

                            <button type="submit" class="problem-save-btn">Simpan</button>
                        </form>

                        <form method="POST" action="{{ route('admin.iot-problems.destroy', $problem) }}" onsubmit="return confirm('Hapus laporan masalah IoT ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="problem-delete-btn">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="problem-empty">
                    Belum ada pesan masalah IoT yang dikirim oleh petani.
                </div>
            @endforelse
        </div>

    </section>

    @endif

</main>


<!-- MODAL TAMBAH AKUN BARU -->
@php
    $hasAddAccountError = $errors->hasAny(['name', 'username', 'email', 'password', 'role', 'plan']);
@endphp
<div
    id="addAccountModal"
    class="modal-overlay {{ $hasAddAccountError ? 'active' : '' }}"
    onclick="closeModalOnBackdrop(event)"
>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="addAccountModalTitle">
        <div class="modal-header">
            <div>
                <h3 id="addAccountModalTitle">Tambah Akun Baru</h3>
                <p>Buat akun Petani, Penyuluh Pertanian, atau Administrator baru.</p>
            </div>
            <button type="button" class="modal-close" onclick="closeAddAccountModal()" aria-label="Tutup">&times;</button>
        </div>

        @if($hasAddAccountError)
            <div class="alert-banner alert-error" style="margin-bottom: 16px;">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="account_name">Nama Lengkap</label>
                <input
                    type="text"
                    id="account_name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Dedi Supriadi"
                    required
                >
            </div>

            <div class="form-group">
                <label for="account_username">Username</label>
                <input
                    type="text"
                    id="account_username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Contoh: dedi atau dedi@petanicerdas.id"
                    required
                >
                <span class="field-hint">Digunakan untuk login (tanpa spasi).</span>
            </div>

            <div class="form-group">
                <label for="account_email">Email (Opsional)</label>
                <input
                    type="email"
                    id="account_email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Contoh: dedi@petanicerdas.id"
                >
            </div>

            <div class="form-group">
                <label for="account_password">Password</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        id="account_password"
                        name="password"
                        placeholder="Minimal 4 karakter"
                        minlength="4"
                        required
                    >
                    <button
                        type="button"
                        class="toggle-password-btn"
                        onclick="toggleAdminPassword('account_password', this)"
                        aria-label="Lihat Password"
                    >
                        <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="account_role">Peran (Role)</label>
                    <select id="account_role" name="role" onchange="togglePlanField()" required>
                        <option value="petani" {{ old('role', 'petani') === 'petani' ? 'selected' : '' }}>Petani Mandiri</option>
                        <option value="penyuluh" {{ old('role') === 'penyuluh' ? 'selected' : '' }}>Penyuluh Pertanian</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="account_status">Status Akun</label>
                    <select id="account_status" name="status" required>
                        <option value="Aktif" {{ old('status', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Non-Aktif" {{ old('status') === 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>
            </div>

            <div class="form-group" id="planFieldGroup">
                <label for="account_plan">Paket Langganan</label>
                <select id="account_plan" name="plan">
                    <option value="free" {{ old('plan', 'free') === 'free' ? 'selected' : '' }}>Gratis (Trial)</option>
                    <option value="basic" {{ old('plan') === 'basic' ? 'selected' : '' }}>Premium Basic</option>
                    <option value="iot" {{ old('plan') === 'iot' ? 'selected' : '' }}>Premium IoT</option>
                </select>
            </div>

            <div class="form-group" id="internalAccessNote" style="display: none;">
                <label>Paket Langganan</label>
                <input type="text" value="Akses Internal" disabled style="background: #f8fafc; color: #8492a2;">
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-button" onclick="closeAddAccountModal()">Batal</button>
                <button type="submit" class="save-button">Simpan Akun Baru</button>
            </div>
        </form>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">

    <span>
        © 2026 Petani Cerdas. Sistem Informasi Pertanian Presisi berbasis IoT.
    </span>

    <span>
        Dokumentasi API &nbsp; · &nbsp; Bantuan
    </span>

</footer>

<script>
    function openAddAccountModal() {
        const modal = document.getElementById('addAccountModal');
        if (!modal) return;
        modal.classList.add('active');
        togglePlanField();
        const nameInput = document.getElementById('account_name');
        if (nameInput) nameInput.focus();
    }

    function closeAddAccountModal() {
        const modal = document.getElementById('addAccountModal');
        if (!modal) return;
        modal.classList.remove('active');
    }

    function closeModalOnBackdrop(event) {
        if (event.target.id === 'addAccountModal') {
            closeAddAccountModal();
        }
    }

    function togglePlanField() {
        const roleSelect = document.getElementById('account_role');
        const planGroup = document.getElementById('planFieldGroup');
        const planSelect = document.getElementById('account_plan');
        const internalNote = document.getElementById('internalAccessNote');

        if (!roleSelect || !planGroup || !planSelect || !internalNote) return;

        const isPetani = roleSelect.value === 'petani';
        planGroup.style.display = isPetani ? 'block' : 'none';
        planSelect.disabled = !isPetani;
        internalNote.style.display = isPetani ? 'none' : 'block';
    }

    function toggleAdminPassword(inputId, button) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const eyeOpen = button.querySelector('.eye-open');
        const eyeClosed = button.querySelector('.eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.style.display = 'none';
            eyeClosed.style.display = 'block';
        } else {
            input.type = 'password';
            eyeOpen.style.display = 'block';
            eyeClosed.style.display = 'none';
        }
    }

    let currentAdminNotifFilter = 'all';

    function toggleAdminNotifications() {
        const dropdown = document.getElementById('adminDashboardNotifDropdown');
        const button = document.getElementById('adminNotifButton');
        if (!dropdown || !button) return;
        const isHidden = dropdown.classList.contains('hidden');
        dropdown.classList.toggle('hidden', !isHidden);
        button.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
    }

    function closeAdminNotifications() {
        const dropdown = document.getElementById('adminDashboardNotifDropdown');
        const button = document.getElementById('adminNotifButton');
        if (!dropdown || !button) return;
        dropdown.classList.add('hidden');
        button.setAttribute('aria-expanded', 'false');
    }

    function filterAdminNotifications(filter) {
        currentAdminNotifFilter = filter;
        const tabAll = document.getElementById('adminTabAll');
        const tabUnread = document.getElementById('adminTabUnread');
        if (tabAll && tabUnread) {
            tabAll.classList.toggle('active', filter === 'all');
            tabUnread.classList.toggle('active', filter === 'unread');
        }
        syncAdminNotificationCounts();
    }

    function applyAdminNotificationReadUI(itemEl) {
        if (!itemEl) return;
        itemEl.dataset.notifRead = 'true';
        itemEl.classList.remove('unread');
        const dot = itemEl.querySelector('.notif-item-dot');
        if (dot) dot.classList.add('hidden');
        const readBtn = itemEl.querySelector('.notif-read-btn');
        if (readBtn) readBtn.remove();
    }

    function syncAdminNotificationCounts() {
        const items = Array.from(document.querySelectorAll('#adminNotifList .notif-item'));
        let unreadCount = 0;
        let visibleCount = 0;

        items.forEach((item) => {
            const isUnread = item.dataset.notifRead === 'false';
            if (isUnread) unreadCount++;
            const shouldShow = currentAdminNotifFilter === 'all' || isUnread;
            item.classList.toggle('hidden', !shouldShow);
            if (shouldShow) visibleCount++;
        });

        const badge = document.getElementById('adminNotifBadge');
        const headerUnread = document.getElementById('adminNotifHeaderUnread');
        const markAllBtn = document.getElementById('adminMarkAllNotifBtn');
        const tabUnreadCount = document.getElementById('adminTabUnreadCount');
        const emptyState = document.getElementById('adminNotifEmptyState');

        if (badge) {
            badge.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
            badge.classList.toggle('hidden', unreadCount === 0);
        }
        if (headerUnread) {
            headerUnread.textContent = unreadCount + ' baru';
            headerUnread.classList.toggle('hidden', unreadCount === 0);
        }
        if (markAllBtn) {
            markAllBtn.classList.toggle('hidden', unreadCount === 0);
        }
        if (tabUnreadCount) {
            tabUnreadCount.textContent = String(unreadCount);
        }
        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    async function markSingleAdminNotificationRead(itemEl) {
        if (!itemEl) return;
        const key = itemEl.dataset.notifKey;
        if (!key || itemEl.dataset.notifRead === 'true') return;

        applyAdminNotificationReadUI(itemEl);
        syncAdminNotificationCounts();

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        try {
            await fetch(@json(route('admin.notifikasi.read')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ key }),
                keepalive: true,
            });
        } catch (e) {
            // UI already updated optimistically
        }
    }

    async function openAdminNotification(itemEl) {
        if (!itemEl) return;
        const url = itemEl.dataset.notifUrl;
        await markSingleAdminNotificationRead(itemEl);
        if (url) {
            window.location.href = url;
        }
    }

    async function markAllAdminNotificationsRead() {
        document.querySelectorAll('#adminNotifList .notif-item').forEach(applyAdminNotificationReadUI);
        syncAdminNotificationCounts();

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        try {
            await fetch(@json(route('admin.notifikasi.read-all')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
            });
        } catch (e) {
            // UI already updated optimistically
        }
    }

    function filterDashboardProblems(status, btn) {
        document.querySelectorAll('.problem-filters .problem-filter-btn').forEach(el => {
            el.classList.remove('active');
        });
        if (btn) btn.classList.add('active');

        document.querySelectorAll('#dashboardProblemList .problem-card').forEach(card => {
            const match = status === 'Semua' || card.dataset.status === status;
            card.classList.toggle('hidden', !match);
        });
    }

    document.addEventListener('click', function (event) {
        const wrapper = document.getElementById('adminNotifWrapper');
        if (wrapper && !wrapper.contains(event.target)) {
            closeAdminNotifications();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAddAccountModal();
            closeAdminNotifications();
        }
    });

    togglePlanField();

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>

</body>
</html>
