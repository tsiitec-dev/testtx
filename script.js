document.addEventListener('DOMContentLoaded', () => {
    // === CONFIGURAÇÕES DA PREVISÃO DO TEMPO ===
    // Cidade do evento
    const CITY_NAME = "Sorocaba"; 
    // Sua chave de API do OpenWeatherMap
    const API_KEY = "d81a0922ad6c98a45acc458f6e1dae85"; 
    
    // Elementos do DOM para manipulação
    const cityNameElement = document.getElementById('city-name');
    const temperatureElement = document.getElementById('temperature');
    const descriptionElement = document.getElementById('description');
    const iconElement = document.getElementById('weather-icon');
    
    // Função assíncrona para buscar os dados da API
    const fetchWeather = async () => {
        const url = `https://api.openweathermap.org/data/2.5/weather?q=${"Sorocaba, BR"}&appid=${"d81a0922ad6c98a45acc458f6e1dae85"}&units=metric&lang=pt`;
        try {
            const response = await fetch(url);
            const data = await response.json();
    
            if (data.cod === 200) {
                updateWeatherPanel(data);
            } else {
                console.error('Erro ao buscar previsão do tempo:', data.message);
                cityNameElement.textContent = "Erro!";
                temperatureElement.textContent = "";
                descriptionElement.textContent = "Cidade não encontrada ou erro na API.";
                iconElement.src = "";
            }
        } catch (error) {
            console.error('Falha na requisição da API:', error);
            cityNameElement.textContent = "Erro!";
            temperatureElement.textContent = "";
            descriptionElement.textContent = "Falha ao conectar com o servidor.";
            iconElement.src = "";
        }
    };
    
    // Função para atualizar o HTML com os dados recebidos
    const updateWeatherPanel = (data) => {
        cityNameElement.textContent = data.name;
        temperatureElement.textContent = `${Math.round(data.main.temp)}°C`;
        descriptionElement.textContent = data.weather[0].description;
        
        const iconCode = data.weather[0].icon;
        iconElement.src = `https://openweathermap.org/img/wn/${iconCode}@2x.png`;
        iconElement.alt = data.weather[0].description;
    };
    
    // Chama a função para buscar a previsão do tempo assim que a página é carregada
    fetchWeather();
});