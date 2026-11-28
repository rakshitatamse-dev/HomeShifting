<!DOCTYPE html>
<html>
<head>
    <title>Simple Razorpay Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <h2>Pay with Razorpay</h2>
    <form id="paymentForm">
        <label>User ID:</label>
        <input type="text" id="user_id" required><br><br>

        <label>Amount (INR):</label>
        <input type="number" id="amount" required min="1"><br><br>

        <button type="button" onclick="payNow()">Pay Now</button>
    </form>

    <script>
        function payNow() {
            var userId = document.getElementById("user_id").value.trim();
            var amountValue = document.getElementById("amount").value;

            if (!userId || !amountValue || parseFloat(amountValue) < 1) {
                alert("Please enter a valid user ID and amount (>= ₹1).");
                return;
            }

            var amount = parseInt(amountValue) * 100; // INR to paise

            var options = {
                "key": "rzp_test_YOURKEYHERE", // ✅ Replace this with your actual Razorpay Test Key
                "amount": amount,
                "currency": "INR",
                "name": "Test Shop",
                "description": "Payment for User: " + userId,
                "handler": function (response) {
                    alert("✅ Payment Successful!\nPayment ID: " + response.razorpay_payment_id);
                },
                "prefill": {
                    "name": "Test User",
                    "email": "test@example.com",
                    "contact": "9999999999"
                },
                "theme": {
                    "color": "#3399cc"
                }
            };

            var rzp = new Razorpay(options);
            rzp.open();
        }
    </script>
</body>
</html>
