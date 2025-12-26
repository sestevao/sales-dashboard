<script setup>
import { ref, computed } from 'vue';
import "leaflet/dist/leaflet.css";
import { LMap, LTileLayer, LCircleMarker, LPopup, LControl } from "@vue-leaflet/vue-leaflet";

const props = defineProps({
    regionData: {
        type: Array,
        required: true
    }
});

const zoom = ref(5);
const center = ref([54.5, -4.0]); // Center of UK roughly

// Coordinates for UK regions
const regionCoordinates = {
    'London': [51.5074, -0.1278],
    'South East': [51.2, -0.5],
    'South West': [50.8, -3.5],
    'West Midlands': [52.4862, -1.8904],
    'North West': [53.5, -2.5],
    'North East': [55.0, -1.5],
    'Yorkshire and the Humber': [53.8, -1.0],
    'East Midlands': [52.8, -0.8],
    'East of England': [52.2, 0.5],
    'Scotland': [56.5, -4.0],
    'Wales': [52.3, -3.6],
    'Northern Ireland': [54.6, -6.7]
};

const mapData = computed(() => {
    return props.regionData.map(item => {
        const coords = regionCoordinates[item.region] || [51.5, -0.1]; 
        return {
            ...item,
            coords,
        };
    });
});

const maxTotal = computed(() => Math.max(...props.regionData.map(d => parseFloat(d.total))));

const getRadius = (total) => {
    const max = maxTotal.value || 1;
    // Base radius 10, max extra 30
    return 10 + (total / max) * 30; 
};

const getColor = (total) => {
     const max = maxTotal.value || 1;
     const ratio = total / max;
     if (ratio > 0.8) return '#10b981'; // Emerald (High)
     if (ratio > 0.6) return '#3b82f6'; // Blue (Good)
     if (ratio > 0.4) return '#f59e0b'; // Amber (Average)
     if (ratio > 0.2) return '#f97316'; // Orange (Low)
     return '#ef4444'; // Red (Critical)
}

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-GB', {
        style: 'currency',
        currency: 'GBP',
    }).format(value);
};

</script>

<template>
    <div style="height: 100%; width: 100%; min-height: 400px;">
        <l-map ref="map" v-model:zoom="zoom" :center="center" :use-global-leaflet="false">
            <l-tile-layer
                url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                layer-type="base"
                name="OpenStreetMap"
                attribution="&copy; <a href='http://www.openstreetmap.org/copyright'>OpenStreetMap</a>"
            ></l-tile-layer>

            <l-circle-marker
                v-for="region in mapData"
                :key="region.region"
                :lat-lng="region.coords"
                :radius="getRadius(region.total)"
                :color="getColor(region.total)"
                :fill="true"
                :fill-opacity="0.7"
                :fill-color="getColor(region.total)"
            >
                <l-popup>
                    <div class="p-2 text-center">
                        <h4 class="font-bold text-gray-900 text-base">{{ region.region }}</h4>
                        <p class="text-sm font-semibold text-indigo-600">{{ formatCurrency(region.total) }}</p>
                    </div>
                </l-popup>
            </l-circle-marker>

            <l-control position="bottomright">
                <div class="bg-white p-3 rounded-lg shadow-md text-xs border border-gray-200">
                    <h4 class="font-bold mb-2 text-gray-800">Sales Performance</h4>
                    <div class="flex items-center mb-1">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 mr-2" style="background-color: #10b981;"></span> 
                        <span class="text-gray-600">Excellent (>80%)</span>
                    </div>
                    <div class="flex items-center mb-1">
                        <span class="w-3 h-3 rounded-full bg-blue-500 mr-2" style="background-color: #3b82f6;"></span> 
                        <span class="text-gray-600">Good (>60%)</span>
                    </div>
                    <div class="flex items-center mb-1">
                        <span class="w-3 h-3 rounded-full bg-amber-500 mr-2" style="background-color: #f59e0b;"></span> 
                        <span class="text-gray-600">Average (>40%)</span>
                    </div>
                    <div class="flex items-center mb-1">
                        <span class="w-3 h-3 rounded-full bg-orange-500 mr-2" style="background-color: #f97316;"></span> 
                        <span class="text-gray-600">Below Avg (>20%)</span>
                    </div>
                    <div class="flex items-center">
                        <span class="w-3 h-3 rounded-full bg-red-500 mr-2" style="background-color: #ef4444;"></span> 
                        <span class="text-gray-600">Low (&lt;20%)</span>
                    </div>
                </div>
            </l-control>
        </l-map>
    </div>
</template>

<style>
/* Ensure map tiles render correctly */
.leaflet-pane {
    z-index: 10 !important;
}
.leaflet-bottom.leaflet-right {
    z-index: 20 !important;
}
</style>