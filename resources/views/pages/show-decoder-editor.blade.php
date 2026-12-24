<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Decoder Editor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-50">
    <x-layouts.app>
        <livewire:show-decoder-editor :id="$id ?? null" />
    </x-layouts.app>
    @livewireScripts
</body>
</html>
