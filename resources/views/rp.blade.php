@extends('common.masterlayout')

@section('title', 'Refund Policy – Indyastuff')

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
              <h1>Refund Policy</h1>
            </div>

            <div class="content">

              <div class="section">
                <p>Thank you for shopping with <strong>Indyastuff</strong>. We take great pride in delivering authentic Indian sarees—including Mithila Painting Sarees, Banarasi Sarees, Handloom Sarees, Designer Sarees, and many more styles—to customers worldwide. Our Refund Policy is designed to ensure transparency and customer satisfaction.</p>
              </div>

              <div class="section">
                <h2>1. Eligibility for Refunds</h2>
                <p>Due to the nature of ethnic and handcrafted products, refunds are provided only under specific conditions. You may be eligible for a refund if:</p>
                <ul>
                  <li>You received a damaged, defective, or incorrect product.</li>
                  <li>The product is significantly different from what was described on our website.</li>
                  <li>You report the issue within 48 hours of delivery with valid photo/video proof.</li>
                </ul>
                <p><strong>Refunds are NOT provided for:</strong></p>
                <ul>
                  <li>Change of mind / dislike of color or design</li>
                  <li>Slight color variations (due to lighting or screen differences)</li>
                  <li>Custom-stitched, altered, or personalized orders</li>
                  <li>Items purchased during sale or clearance</li>
                </ul>
              </div>

              <div class="section">
                <h2>2. Return Conditions</h2>
                <ul>
                  <li>The saree must be unused, unwashed, and in original condition.</li>
                  <li>All tags, packaging materials, and accessories must be intact.</li>
                  <li>The product must be shipped back only after Indyastuff approves the return request.</li>
                  <li>Returns without approval will not be accepted.</li>
                </ul>
              </div>

              <div class="section">
                <h2>3. Return Request Process</h2>
                <p>To request a refund or return:</p>
                <ul>
                  <li>Email us at <a href="mailto:indyastuff21@gmail.com" style="text-decoration: none;">indyastuff21@gmail.com</a> or WhatsApp us at <strong>+91 8986235644</strong> within 48 hours of delivery.</li>
                  <li>Attach clear photos/videos showing:</li>
                  <ul>
                    <li>Damage or defect</li>
                    <li>Wrong product received</li>
                    <li>Packaging condition</li>
                  </ul>
                </ul>
                <p>Our team will review the request within 2–3 business days. If approved, we will share the return shipping instructions.</p>
              </div>

              <div class="section">
                <h2>4. Return Shipping Cost</h2>
                <ul>
                  <li>For damaged/incorrect items, Indyastuff covers the return shipping.</li>
                  <li>For any other approved return (rare cases), the customer must pay the return shipping cost.</li>
                  <li>We recommend using a reliable tracking-enabled courier service.</li>
                </ul>
              </div>

              <div class="section">
                <h2>5. Refund Processing Time</h2>
                <ul>
                  <li>Once the returned product is received and inspected, refunds are processed within 7–10 business days.</li>
                  <li>Refunds are issued to the original mode of payment.</li>
                  {{-- <li>For Cash-on-Delivery (COD) orders, refunds are sent via bank transfer / UPI.</li> --}}
                </ul>
              </div>

              <div class="section">
                <h2>6. Non-Delivery or Lost Packages</h2>
                <p>If your order is lost in transit or never delivered:</p>
                <ul>
                  <li>We will conduct a verification with the courier service.</li>
                  <li>Upon confirmation, you will receive a full refund or free replacement.</li>
                </ul>
              </div>

              <div class="section">
                <h2>7. International Orders (USA, UK & Other Countries)</h2>
                <ul>
                  <li>Customs duties, import taxes, or clearance fees are non-refundable.</li>
                  <li>In case of returns, the customer must ensure proper international packaging.</li>
                  <li>Delivery delays caused by customs are not eligible for refunds.</li>
                </ul>
              </div>

              <div class="section">
                <h2>8. Order Cancellation</h2>
                <ul>
                  <li>Orders may be cancelled within 12 hours of purchase.</li>
                  <li>Once shipped, orders cannot be cancelled.</li>
                </ul>
              </div>

              <div class="section">
                <h2>9. Contact Us</h2>
                <p>If you have any questions or concerns about our refund policy, please contact us:</p>
                <p><strong>Indyastuff</strong><br>
                Email: indyastuff21@gmail.com<br>
                Phone: +91 8986235644<br>
                Website: www.indyastuff.com</p>
              </div>

              <div class="footer">
                <p>Last Updated: {{ date('F Y') }}</p>
              </div>

            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
