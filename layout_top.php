<?php if (!isset($page_title)) $page_title = "Mizan's Mansion"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Bengali:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body{
            font-family:Inter,sans-serif;
            background:linear-gradient(135deg,#dbeafe,#eef2ff,#f8fafc);
            min-height:100vh;
        }
        .sidebar{
            min-height:100vh;
            background:linear-gradient(180deg,#0f172a,#1e293b);
            color:#fff;
            padding:24px 18px;
        }
        .sidebar a{
            color:#cbd5e1;
            text-decoration:none;
            display:block;
            padding:12px 14px;
            border-radius:14px;
            margin-bottom:8px;
            font-weight:600;
        }
        .sidebar a:hover,.sidebar a.active{
            background:rgba(255,255,255,0.1);
            color:#fff;
        }
        .content-wrap{padding:24px;}
        .glass{
            background:#fff;
            border-radius:24px;
            box-shadow:0 15px 40px rgba(15,23,42,.08);
            border:1px solid #eef2f7;
        }
        .stat-card{
            padding:20px;
            border-radius:24px;
            background:#fff;
            box-shadow:0 15px 40px rgba(15,23,42,.08);
            border:1px solid #eef2f7;
        }
        .topbar{
            padding:18px 22px;
            border-radius:22px;
            background:rgba(255,255,255,.75);
            backdrop-filter:blur(10px);
            margin-bottom:22px;
            box-shadow:0 10px 30px rgba(15,23,42,.06);
        }
        .form-control,.form-select,.btn{border-radius:14px;}
        .bangla{font-family:'Noto Sans Bengali',sans-serif;}
        @media print{
            .no-print{display:none!important;}
        }
    </style>
</head>
<body>