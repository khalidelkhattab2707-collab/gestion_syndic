<!DOCTYPE html>
<html class="light" lang="fr">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo $title ?? 'Gestion Syndic'; ?> | Nexus Patrimoine</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-background": "#161c24",
                        "outline-variant": "#c4c6d0",
                        "secondary-container": "#dde3ee",
                        "inverse-on-surface": "#ecf1fc",
                        "outline": "#747780",
                        "secondary-fixed": "#dde3ee",
                        "on-error": "#ffffff",
                        "inverse-primary": "#afc6fa",
                        "surface-container-low": "#eef4ff",
                        "background": "#f8f9ff",
                        "error": "#ba1a1a",
                        "on-secondary-fixed-variant": "#414750",
                        "on-primary": "#ffffff",
                        "inverse-surface": "#2b3139",
                        "surface-container-lowest": "#ffffff",
                        "on-surface-variant": "#44474f",
                        "secondary": "#595f68",
                        "tertiary-container": "#2a3445",
                        "primary-container": "#1a335e",
                        "surface-dim": "#d5dae5",
                        "on-tertiary": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-variant": "#dde3ee",
                        "primary-fixed-dim": "#afc6fa",
                        "on-primary-fixed": "#001a41",
                        "tertiary-fixed-dim": "#bdc7dc",
                        "surface-tint": "#475e8c",
                        "surface": "#f8f9ff",
                        "on-secondary": "#ffffff",
                        "secondary-fixed-dim": "#c1c7d2",
                        "tertiary-fixed": "#d9e3f9",
                        "on-primary-container": "#859cce",
                        "on-error-container": "#93000a",
                        "on-secondary-fixed": "#161c24",
                        "on-tertiary-fixed-variant": "#3d4759",
                        "on-surface": "#161c24",
                        "surface-container-high": "#e3e8f4",
                        "tertiary": "#151f2f",
                        "primary": "#001d47",
                        "on-tertiary-container": "#929cb1",
                        "surface-bright": "#f8f9ff",
                        "surface-container-highest": "#dde3ee",
                        "on-primary-fixed-variant": "#2f4672",
                        "on-secondary-container": "#5f656e",
                        "on-tertiary-fixed": "#121c2c",
                        "surface-container": "#e9eef9",
                        "primary-fixed": "#d8e2ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "fontFamily": {
                        "headline": ["Inter"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                },
            },
        }
    </script>
    <link rel="stylesheet" href="<?php echo rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'); ?>/style/style.css">
</head>
<body class="bg-surface font-body text-on-surface">

