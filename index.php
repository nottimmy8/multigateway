<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nashles - Web Design, Digital Marketing, SEO Services</title>
</head>
<body>
   <header>
    <h1>Nashles Services</h1>
    <p>Your trusted partner in web design, digital marketing, and SEO.</p>

   </header> 
   <section>
    <h2>Choose a service and a payment Gateway</h2>
    <hr>
    <div class="payment-form">
        <form action="process_payment.php" method="POST">
            <label for="service">Select Service:</label>
            <div class="form-group">
               <label >Your Email:</label>
               <input type="email" name="email" value="">
</div>

           <div class="form-group">
               <label >Select a Service:</label>
               <select name="service" >
                   <option value="">--Select a Service--</option>
                   <option value="web_design">Web Design</option>
                   <option value="digital_marketing">Digital Marketing</option>
                   <option value="seo">SEO Services</option>
               </select>
</div>
<div class="form-group">
    <label >Select Payment Gateway:</label>
   <input type="radio" name="gateway" value="paystack" checked> Paystack <br>
   <input type="radio" name="gateway" value="flutterwave"> Flutterwave
   
</div>
            <button type="submit" class="payment-button">Pay Now</button>
        </form>
    </div>
   </section>

   <footer>
    <p>© 2025 Nashles Services. All rights reserved.</p>
   </footer>
</body>
</html>