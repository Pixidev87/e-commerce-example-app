<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/scss/bootstrap.scss', 'resources/js/app.js'])
</head>
<body>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.toastAlert('success', 'This is a success message!');
        });
    </script>
</body>
</html>