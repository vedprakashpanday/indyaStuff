@extends('common.masterlayout')

@section('title', 'Shipping Policy – Indyastuff')

@push('link')
<style>
    @page {
        margin: 40px 50px;
    }
    body {
        font-family: 'DejaVu Sans', sans-serif;
        color: #333;
        line-height: 1.6;
        font-size: 12pt;
    }
    h1, h3 {
        color: #6c2c91;
        text-align: center;
        margin-bottom: 10px;
    }
    h2 {
        color: #6c2c91;
        text-align: start;
        margin-bottom: 10px;
        font-size: 16pt;
        margin-top: 25px;
    }
    h1 {
        font-size: 20pt;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    p, li {
        text-align: justify;
    }
    ul {
        margin: 0 0 10px 25px;
    }
    .section {
        margin-bottom: 20px;
    }
    .footer {
        text-align: center;
        font-size: 10pt;
        color: #777;
        margin-top: 30px;
        border-top: 1px solid #ccc;
        padding-top: 10px;
    }
    .header {
        text-align: center;
        border-bottom: 2px solid #6c2c91;
        padding-bottom: 5px;
        margin-bottom: 20px;
    }
    .header img {
        width: 70px;
        margin-bottom: 5px;
    }
</style>
@endpush

@section('main')
<section class="py-5" style="background-color:#f9f7f4;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="background-color:#ffffff;">
          <div class="card-body p-5">

            <div class="header">
              <img src="{{ asset('assets/images/logo.png') }}" alt="Indyastuff Logo">
              <h1>Shipping Policy</h1>
            </div>

            <div class="content">
              <div class="section">
                <p><strong>Last Updated:</strong> {{ date('F d, Y') }}</p>
                <p>At <strong>Indyastuff</strong>, we are committed to delivering premium-quality sarees from India to customers around the world with care, transparency, and reliability. This Shipping Policy outlines how we process, ship, and deliver your orders.</p>
              </div>

              <div class="section">
                <h2>1. Order Processing Time</h2>
                <ul>
                  <li>All orders are processed within 2–4 business days after payment is confirmed.</li>
                  <li>Orders are not processed on weekends or public holidays.</li>
                  <li>In case of any delay due to high order volume or product customization, we will notify you by email or WhatsApp.</li>
                </ul>
              </div>

              <div class="section">
                <h2>2. Shipping Destinations</h2>
                <p>We currently ship internationally from India to the United States, United Kingdom, and other major countries worldwide.</p>
                <p>If your location is not supported or requires additional verification, our support team will contact you.</p>
              </div>

              <div class="section">
                <h2>3. Shipping Methods & Delivery Time</h2>
                <p>We partner with reliable international courier services such as:</p>
                <ul>
                  <li>DHL Express</li>
                  <li>FedEx</li>
                  <li>Aramex</li>
                  <li>India Post International (EMS)</li>
                </ul>
                <p><strong>Estimated Delivery Times:</strong></p>
                <ul>
                  <li>USA: 7–12 business days</li>
                  <li>UK: 5–10 business days</li>
                  <li>Other Countries: 7–15 business days</li>
                </ul>
                <p>Delivery times may vary due to customs clearance, weather, or courier delays.</p>
              </div>

              <div class="section">
                <h2>4. Shipping Charges</h2>
                <p>Shipping charges are calculated at checkout based on the destination country, package weight, and selected courier service.</p>
                <p>Indyastuff may offer free shipping promotions from time to time.</p>
              </div>

              <div class="section">
                <h2>5. Customs, Duties & Taxes</h2>
                <p>All international shipments may be subject to customs duties, taxes, or import fees, depending on the destination country’s regulations. These charges are not included in your order or shipping cost and must be paid by the customer at the time of delivery. Indyastuff is not responsible for delays caused by customs clearance.</p>
              </div>

              <div class="section">
                <h2>6. Order Tracking</h2>
                <p>Once your order is shipped, you will receive a tracking number via email or WhatsApp. You can track your shipment on the courier’s official website.</p>
              </div>

              <div class="section">
                <h2>7. Incorrect Address or Delivery Issues</h2>
                <p>Please ensure your shipping address is accurate and complete before placing your order. Indyastuff is not responsible for non-delivery caused by incorrect or incomplete address information provided by the customer. If a package is returned due to an incorrect address, reshipping charges will apply.</p>
              </div>

              <div class="section">
                <h2>8. Lost, Stolen, or Damaged Packages</h2>
                <p>If your package arrives damaged, please contact us within 48 hours with photos/videos of the packaging and product. For lost or stolen packages, we will assist you with the courier investigation. Indyastuff is not responsible for packages marked as “Delivered” by the courier.</p>
              </div>

              <div class="section">
                <h2>9. Order Cancellation</h2>
                <ul>
                  <li>Orders can only be cancelled within 12 hours of placing the order.</li>
                  <li>Once shipped, the order cannot be cancelled.</li>
                </ul>
              </div>

              <div class="section">
                <h2>10. Contact Us</h2>
                <p>For any shipping-related questions, feel free to contact our support team:</p>
                <p><strong>Indyastuff</strong><br>
                📧 Email: indyastuff21@gmail.com<br>
                🌐 Website: www.indyastuff.com<br>
                📱 WhatsApp/Phone: +91 8986235644</p>
              </div>

              <div class="footer">
                <p>Crafted with care, shipped with trust — Indyastuff<br>Last Updated: {{ date('F Y') }}</p>
              </div>

            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
