<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Todo List App' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Space Grotesk', sans-serif;
        }
        
        .neo-brutal-shadow {
            box-shadow: 6px 6px 0px rgba(0, 0, 0, 0.8);
        }
        
        .neo-brutal-shadow-sm {
            box-shadow: 4px 4px 0px rgba(0, 0, 0, 0.7);
        }
        
        .neo-brutal-shadow-hover {
            transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .neo-brutal-shadow-hover:hover {
            transform: translate(2px, 2px);
            box-shadow: 4px 4px 0px rgba(0, 0, 0, 0.7);
        }
        
        .neo-brutal-shadow-hover:active {
            transform: translate(3px, 3px);
            box-shadow: 3px 3px 0px rgba(0, 0, 0, 0.6);
        }
        
        .todo-card {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .todo-card:hover {
            transform: translateY(-6px);
        }
        
        .checkbox-custom {
            appearance: none;
            width: 30px;
            height: 30px;
            border: 3px solid rgba(0, 0, 0, 0.8);
            background: #fff;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            border-radius: 4px;
        }
        
        .checkbox-custom:hover {
            background: #f0fdf4;
            transform: scale(1.1);
        }
        
        .checkbox-custom:checked {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
            border-color: rgba(0, 0, 0, 0.8);
        }
        
        .checkbox-custom:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-weight: 900;
            font-size: 18px;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .slide-in {
            animation: slideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.03);
            }
        }
        
        .pulse-animation {
            animation: pulse 3s ease-in-out infinite;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes modalSlideIn {
            from {
                transform: translate(-50%, -60%);
                opacity: 0;
            }
            to {
                transform: translate(-50%, -50%);
                opacity: 1;
            }
        }
        
        .modal-backdrop {
            animation: modalFadeIn 0.3s ease;
        }
        
        .modal-content {
            animation: modalSlideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        input:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(147, 197, 253, 0.4);
        }
        
        .smooth-rounded {
            border-radius: 12px;
        }
        
        .smooth-border {
            border: 3px solid rgba(0, 0, 0, 0.75);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    {{ $slot }}
</body>
</html>
