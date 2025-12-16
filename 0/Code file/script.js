$(document).ready(function() {
    // Initialize gauges
    var gaugeTemperature = new JustGage({
        id: "gauge-temperature",
        value: 0,
        min: 0,
        max: 100,
        title: "Temperature",
        titleFontColor: "#ffffff",
        valueFontColor: "#ffffff",
        gaugeColor: "#6c757d",
        levelColors: ["#28a745", "#ffc107", "#dc3545"]
    });

    var gaugeVoltage = new JustGage({
        id: "gauge-voltage",
        value: 0,
        min: 0,
        max: 100,
        title: "Voltage",
        titleFontColor: "#ffffff",
        valueFontColor: "#ffffff",
        gaugeColor: "#6c757d",
        levelColors: ["#28a745", "#ffc107", "#dc3545"]
    });

    var gaugeFlowrate = new JustGage({
        id: "gauge-flowrate",
        value: 0,
        min: 0,
        max: 100,
        title: "Flow Rate",
        titleFontColor: "#ffffff",
        valueFontColor: "#ffffff",
        gaugeColor: "#6c757d",
        levelColors: ["#28a745", "#ffc107", "#dc3545"]
    });

    var gaugeTotalFlow = new JustGage({
        id: "gauge-total-flow",
        value: 0,
        min: 0,
        max: 100,
        title: "Total Flow",
        titleFontColor: "#ffffff",
        valueFontColor: "#ffffff",
        gaugeColor: "#6c757d",
        levelColors: ["#28a745", "#ffc107", "#dc3545"]
    });

    function mapValue(value, fromMin, fromMax, toMin, toMax) {
        return (value - fromMin) * (toMax - toMin) / (fromMax - fromMin) + toMin;
    }

    function fetchData() {
        $.ajax({
            url: 'fetch_data.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                // Actual values to be displayed in text boxes
                var temperature = data.temperature;
                var voltage = data.voltage;
                var flowrate = data.flowrate;
                var totalFlow = data.total_flow;

                // Scaled values for gauges
                var scaledTemperature = mapValue(temperature, 0, 100, 0, 100);
                var scaledVoltage = mapValue(voltage, 0, 10, 0, 100);
                var scaledFlowrate = mapValue(flowrate, 0, 10000, 0, 100);
                var scaledTotalFlow = mapValue(totalFlow, 0, 1000000, 0, 100);

                $('#temperature-text').text(temperature);
                $('#voltage-text').text(voltage);
                $('#flowrate-text').text(flowrate);
                $('#total-flow-text').text(totalFlow);

                gaugeTemperature.refresh(scaledTemperature);
                gaugeVoltage.refresh(scaledVoltage);
                gaugeFlowrate.refresh(scaledFlowrate);
                gaugeTotalFlow.refresh(scaledTotalFlow);
            },
            error: function(xhr, status, error) {
                console.log("XHR: ", xhr);
                console.log("Status: ", status);
                console.log("Error: ", error);
                alert('Error retrieving data.');
            }
        });
    }

    fetchData();
    setInterval(fetchData, 1000); // Fetch new data every 1 seconds

    
});
