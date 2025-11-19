<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
       {{-- <!-- Bootstrap CDN -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> --}}

    <title>Invoice #{{ str_replace('#', '', $order->order_id) }}</title>
    <style>
      .invoice-box {
        max-width: 800px;
        margin: auto;
        padding: 30px;
        border: 1px solid #eee;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        font-size: 16px;
        line-height: 24px;
        font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        color: #555;
      }

      .invoice-box table {
        width: 100%;
        line-height: inherit;
        text-align: left;
      }

      .invoice-box table td {
        padding: 5px;
        vertical-align: top;
      }

      .invoice-box table tr td:nth-child(2) {
        text-align: right;
      }

      .invoice-box table tr.top table td {
        padding-bottom: 20px;
      }

      .invoice-box table tr.top table td.title {
        font-size: 35px;
        line-height: 35px;
        color: #333;
      }

      .invoice-box table tr.information table td {
        padding-bottom: 40px;
      }

      .invoice-box table tr.heading td {
        background: #eee;
        border-bottom: 1px solid #ddd;
        font-weight: bold;
      }

      .invoice-box table tr.item td {
        border-bottom: 1px solid #eee;
      }

      .invoice-box table tr.item.last td {
        border-bottom: none;
      }

      .invoice-box table tr.total td:nth-child(2) {
        border-top: 2px solid #eee;
        font-weight: bold;
      }

      @media only screen and (max-width: 600px) {
        .invoice-box table tr.top table td {
          width: 100%;
          display: block;
          text-align: center;
        }

        .invoice-box table tr.information table td {
          width: 100%;
          display: block;
          text-align: center;
        }
      }
    </style>
  </head>

  <body>
    <div class="invoice-box">
      <table cellpadding="0" cellspacing="0">
        <!-- Top Section -->
        <tr class="top">
          <td colspan="2">
            <table>
              <tr>
                <td class="title">
                  <img
                    src="{{ public_path('assets/images/logo.png') }}"
                    style="width: 100%; max-width: 175px"
                    alt="IndyaStuff Logo"
                  />
                </td>
                 
                <td style="padding-top: 3.5rem;">
                  Invoice #: {{ str_replace('#', '', $order->order_id) }}<br />
                  Created: {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}<br />
                  Currency: USD
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- Company & Customer Info -->
        <tr class="information">
          <td colspan="2">
            <table>
              <tr>
                <td>
                  <strong>IndyaStuff</strong><br />
                  Near Exhibition Road<br />
                  Patna, Bihar, India<br />
                  support@indyastuff.com
                </td>

                <td>
                    <i>Billing To:</i>
                  <strong>{{ $order->customer_name }}</strong><br />
                  {{ $order->customer_address }}
                </td>
              </tr>
            </table>
          </td>
        </tr>
        @php
            $qty = preg_replace('/\D/', '',  $order->quantity);
        @endphp
        
        <!-- Payment Info -->
        <tr class="heading">
          <td>Payment Method</td>
          <td>Status</td>
        </tr>
        <tr class="details">
          <td>Online Payment</td>
          <td>Paid</td>
        </tr>

        <!-- Items -->
        <tr class="heading">
          <td>Item</td>
          <td>Price ($)</td>
        </tr>

        @foreach($products as $p)
  @php
      $qty = isset($quantities[$p->id]) 
              ? preg_replace('/\D/', '', $quantities[$p->id]) 
              : 1;
  @endphp
  <tr class="item">
    <td>
      {{ $p->pro_name }}<br>
      <small>{{ $p->material }}</small><br>
      Qty: {{ $qty }}
    </td>
    <td>${{ number_format($p->new_cost, 2) }}</td>
  </tr>
@endforeach

        <tr class="total">
          <td></td>
            <td>Total: 
                @if(isset($isPdf) && $isPdf)
                    ${{ number_format($order->amount, 2) }}
                @else
                   ${{ number_format(((int) $qty) * (int) $p->new_cost, 2) }}
                @endif
            </td>
        </tr>
      </table>

      <br />
      <p style="text-align:center; font-size:14px; color:#777; margin-top:20px;">
        Thank you for shopping with <strong>IndyaStuff</strong>!<br>
        For any queries, contact us at <a href="mailto:support@indyastuff.com">support@indyastuff.com</a>
      </p>
    </div>
  </body>
</html>
