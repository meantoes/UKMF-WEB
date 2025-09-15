<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPH - UKM Fotografi Unhas</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])

</head>
<body class="text-white">
    <main>
        <h1>BPH Test View</h1>
        @foreach($dataPengurus as $data)
            <p>{{ $data['nama'] }} - {{ $data['jabatan'] }}</p>
        @endforeach
    </main>
</body>
</html>