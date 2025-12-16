<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sensor Data Dashboard</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5 maindiv">
        <h1 class="text-center mb-4 maintopic">Flow Meter Data Dashboard - Flow Meter 01</h1>
        <div class="row">
            <div class="col-md-3">
                <div class="card mb-3">
                    <div class="card-header">Temperature (°C)</div>
                    <div class="card-body">
                        <h5 class="card-title" id="temperature-text">Loading...</h5>
                        <div id="gauge-temperature" class="gauge"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card mb-3">
                    <div class="card-header">Voltage (V)</div>
                    <div class="card-body">
                        <h5 class="card-title" id="voltage-text">Loading...</h5>
                        <div id="gauge-voltage" class="gauge"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card mb-3">
                    <div class="card-header">Flow Rate (Nm3/h)</div>
                    <div class="card-body">
                        <h5 class="card-title" id="flowrate-text">Loading...</h5>
                        <div id="gauge-flowrate" class="gauge"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card mb-3">
                    <div class="card-header">Total Flow(Nm3)</div>
                    <div class="card-body">
                        <h5 class="card-title" id="total-flow-text">Loading...</h5>
                        <div id="gauge-total-flow" class="gauge"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.3.0/raphael.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/justgage/1.4.0/justgage.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
