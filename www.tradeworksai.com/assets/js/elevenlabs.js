// ElevenLabs API Integration
// This file provides client-side functions to interact with ElevenLabs API
// Note: The API key should NOT be hardcoded here. Use a backend proxy instead.

// Configuration - IMPORTANT: Replace with your API key from a secure backend
const ELEVENLABS_CONFIG = {
    // This will be set by the backend API endpoint
    apiKey: null,
    baseUrl: 'https://api.elevenlabs.io/v1'
};

/**
 * Get all available voices from ElevenLabs API
 * This function should be called with a backend API endpoint that securely handles the API key
 * @returns {Promise<Array>} Array of voice objects with name, voiceId, and previewUrl
 */
async function getVoices(apiKey = null) {
    try {
        const apiKeyToUse = apiKey || ELEVENLABS_CONFIG.apiKey;
        
        if (!apiKeyToUse) {
            console.error('ElevenLabs API key is not set');
            throw new Error('API key is required');
        }

        const url = `${ELEVENLABS_CONFIG.baseUrl}/voices`;
        const options = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'xi-api-key': apiKeyToUse
            }
        };

        const response = await fetch(url, options);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error("ElevenLabs API Error:", errorText);
            return [];
        }

        const data = await response.json();
        return data.voices.map(voice => ({
            name: voice.name,
            voiceId: voice.voice_id,
            previewUrl: voice.preview_url
        }));
    } catch (error) {
        console.error("Error in getVoices function:", error);
        return [];
    }
}

/**
 * Get voices through a backend proxy (recommended for security)
 * @param {string} proxyUrl - URL of your backend endpoint that handles the ElevenLabs API key
 * @returns {Promise<Array>} Array of voice objects
 */
async function getVoicesFromProxy(proxyUrl = '/api/get-voices') {
    try {
        const response = await fetch(proxyUrl, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            console.error("Failed to fetch voices from proxy");
            return [];
        }

        const data = await response.json();
        return data.voices || data || [];
    } catch (error) {
        console.error("Error fetching voices from proxy:", error);
        return [];
    }
}

// Export functions for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { getVoices, getVoicesFromProxy };
}
