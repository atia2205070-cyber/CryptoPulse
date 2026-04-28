<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CryptoPulse FIX</title>
    <style>
        /* This forces the dark theme and shows the boxes */
        body { background-color: #0b0f1a !important; color: white !important; font-family: Arial; text-align: center; padding: 50px; }
        .input-area { background: #1e293b; padding: 30px; border: 3px solid #22c55e; border-radius: 20px; display: inline-block; }
        input { padding: 15px; font-size: 20px; width: 200px; border-radius: 8px; border: none; }
        select { padding: 15px; font-size: 20px; border-radius: 8px; }
        #result-text { color: #22c55e; font-size: 50px; }
    </style>
</head>
<body>

    <h1>🚀 CryptoPulse FIXED</h1>
    
    <div class="input-area">
        <p>Type the amount here:</p>
        <input type="number" id="amount" value="1">
        
        <select id="fromCurrency">
            <option value="USD">USD</option>
            <option value="SAR">SAR</option>
            <option value="BTC">BTC</option>
        </select>

        <h2 id="result-text">0.00</h2>
        <p>BDT</p>
    </div>

    <script src="script.js"></script>
</body>
</html>