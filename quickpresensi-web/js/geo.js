/**
 * Geolocation & Haversine Distance Calculation Module
 * QuickPresensi Web
 */

const GeoModule = {
  // Hitung jarak 2 titik koordinat (dalam meter) dengan rumus Haversine
  calculateHaversine(lat1, lon1, lat2, lon2) {
    const R = 6371000; // Radius bumi dalam meter
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = 
      Math.sin(dLat / 2) * Math.sin(dLat / 2) +
      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
      Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return Math.round(R * c);
  },

  // Minta koordinat GPS user dari browser (Dinonaktifkan)
  requestUserLocation(onSuccess, onError) {
    if (onSuccess) onSuccess(null, null, null);
  }
};

window.GeoModule = GeoModule;

