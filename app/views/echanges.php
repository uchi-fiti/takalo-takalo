<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Object Exchanges</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body {
        font-family: "Segoe UI", system-ui, sans-serif;
        background: #f9fafb;
        margin: 0;
        padding: 40px;
        color: #111827;
    }

    h1 {
        text-align: center;
        margin-bottom: 30px;
    }

    .exchange-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
        max-width: 1100px;
        margin: auto;
    }

    .exchange-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: transform 0.15s ease;
        position: relative;
    }

    .exchange-card:hover {
        transform: translateY(-4px);
    }

    .objects {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .object-box {
        width: 45%;
        border-radius: 10px;
        padding: 12px;
        background: #f3f4f6;
        text-align: center;
    }

    .object-box img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 8px;
    }

    .arrow {
        font-size: 24px;
        color: #4f46e5;
    }

    .users {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 12px;
    }

    .status {
        font-weight: bold;
        text-transform: uppercase;
        font-size: 12px;
        padding: 6px 10px;
        border-radius: 999px;
        display: inline-block;
    }

    .pending { background: #fef3c7; color: #92400e; }
    .accepted { background: #dcfce7; color: #166534; }
    .refused { background: #fee2e2; color: #991b1b; }

    .actions {
        display: flex;
        gap: 10px;
        margin-top: 12px;
    }

    .btn {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: 0.15s;
    }

    .btn-outline {
        background: transparent;
        border: 2px solid #e5e7eb;
        color: #374151;
    }

    .btn-outline:hover {
        background: #f3f4f6;
    }

    /* YOUR THEME */
    .btn-indigo {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: white;
    }
    .btn-indigo:hover {
        background-color: #4338ca;
        border-color: #4338ca;
        color: white;
    }
</style>
</head>

<body>
<?php if(!isset($id)) $id = 1;?>
<h1>🔁 Object Exchanges</h1>

<div class="exchange-grid">

    <!-- EXCHANGE CARD -->
    <div class="exchange-card">
        <div class="objects">
            <div class="object-box">
                <img src="https://picsum.photos/200?1">
                <strong>Vintage Camera</strong>
            </div>

            <div class="arrow">⇄</div>

            <div class="object-box">
                <img src="https://picsum.photos/200?2">
                <strong>Mountain Bike</strong>
            </div>
        </div>

        <div class="users">
            <span>From: <strong>Alice</strong></span>
            <span>To: <strong>Mark</strong></span>
        </div>

        <span class="status pending">Pending</span>

        <div class="actions">
            <button class="btn btn-indigo">Accept</button>
            <button class="btn btn-outline">Refuse</button>
        </div>
    </div>

    <!-- EXCHANGE CARD -->
    <div class="exchange-card">
        <div class="objects">
            <div class="object-box">
                <img src="https://picsum.photos/200?3">
                <strong>Gaming Keyboard</strong>
            </div>

            <div class="arrow">⇄</div>

            <div class="object-box">
                <img src="https://picsum.photos/200?4">
                <strong>Bluetooth Speaker</strong>
            </div>
        </div>

        <div class="users">
            <span>From: <strong>Kevin</strong></span>
            <span>To: <strong>Sara</strong></span>
        </div>

        <span class="status accepted">Accepted</span>
    </div>

    <!-- EXCHANGE CARD -->
    <div class="exchange-card">
        <div class="objects">
            <div class="object-box">
                <img src="https://picsum.photos/200?5">
                <strong>Art Book</strong>
            </div>

            <div class="arrow">⇄</div>

            <div class="object-box">
                <img src="https://picsum.photos/200?6">
                <strong>Desk Lamp</strong>
            </div>
        </div>

        <div class="users">
            <span>From: <strong>Nina</strong></span>
            <span>To: <strong>Leo</strong></span>
        </div>

        <span class="status refused">Refused</span>
    </div>

</div>

</body>
</html>
