/**
 * Geolocation Helper
 * Obtém a localização do usuário via Geolocation API do navegador
 * Sem dependência de APIs pagas (Google Maps, etc)
 */

export const getGeolocation = () => {
    return new Promise((resolve, reject) => {
        // Verificar se o navegador suporta Geolocation API
        if (!navigator.geolocation) {
            reject(new Error('Geolocation não suportada neste navegador'));
            return;
        }

        // Opções para maior precisão
        const options = {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        };

        navigator.geolocation.getCurrentPosition(
            (position) => {
                resolve({
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude,
                    accuracy: position.coords.accuracy
                });
            },
            (error) => {
                console.error('Erro ao obter localização:', error);
                reject(error);
            },
            options
        );
    });
};

/**
 * Redireciona para a página com os parâmetros de localização
 */
export const redirectWithGeolocation = (targetUrl) => {
    getGeolocation()
        .then((location) => {
            const url = new URL(targetUrl, window.location.origin);
            url.searchParams.append('lat', location.latitude);
            url.searchParams.append('lon', location.longitude);
            window.location.href = url.toString();
        })
        .catch((error) => {
            console.warn('Não foi possível obter localização. Usando localização padrão.', error);
            // Redireciona sem os parâmetros de localização
            window.location.href = targetUrl;
        });
};

/**
 * Obtém localização e chama um callback com os dados
 */
export const getLocationAndExecute = (callback) => {
    getGeolocation()
        .then((location) => {
            callback(location);
        })
        .catch((error) => {
            console.warn('Localização não disponível:', error);
            // Chamar callback com localização padrão se necessário
            callback(null);
        });
};
