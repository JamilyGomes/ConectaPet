
// grafico de barras 

const graficoBarras = document.getElementById("graficoBarras");

if (graficoBarras) {
    new Chart(graficoBarras, {
        type: "bar",
        data: {
            labels: ["DOM", "SEG", "TER", "QUA", "QUI", "SEX", "SAB"],
            datasets: [{
                data: window.dadosSolicitacoesSemana,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}


// gráfico circular

const graficoPizza = document.getElementById("graficoPizza");

if (graficoPizza) {
    new Chart(graficoPizza, {
        type: "doughnut",
        data: {
            labels: ["Aprovadas", "Recusadas", "Pendentes"],
            datasets: [{
                data: window.dadosSolicitacoesStatus,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: "bottom"
                }
            }
        }
    });
}