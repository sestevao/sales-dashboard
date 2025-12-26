<template>
    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Background/Base -->
        <rect width="48" height="48" rx="12" fill="url(#logo-gradient)" />
        
        <!-- Bars -->
        <path d="M12 34h6v-8h-6v8zm10 0h6v-16h-6v16zm10 0h6v-24h-6v24z" fill="white" fill-opacity="0.9" />
        
        <!-- Trend Line -->
        <path d="M10 24 L20 14 L30 18 L40 6" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
        
        <!-- Gradient Definition -->
        <defs>
            <linearGradient id="logo-gradient" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
                <stop stop-color="#4F46E5" /> <!-- Indigo 600 -->
                <stop offset="1" stop-color="#7C3AED" /> <!-- Violet 600 -->
            </linearGradient>
        </defs>
    </svg>
</template>
