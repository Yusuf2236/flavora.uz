<?php

namespace Core;

class Email
{
    private static array $config = [];

    public static function init(): void
    {
        $app = require __DIR__ . '/../../config/app.php';
        self::$config = $app['email'] ?? [];
    }

    public static function send(string $to, string $subject, string $body, bool $isHtml = true): bool
    {
        self::init();
        
        if (empty(self::$config['enabled']) || empty($to)) {
            return false;
        }

        $headers = [
            'From: ' . (self::$config['from_name'] ?? 'Flavor.uz') . ' <' . (self::$config['from_email'] ?? 'noreply@flavor.uz') . '>',
            'Reply-To: ' . (self::$config['reply_to'] ?? self::$config['from_email'] ?? 'noreply@flavor.uz'),
            'X-Mailer: PHP/' . phpversion()
        ];

        if ($isHtml) {
            $headers[] = 'Content-Type: text/html; charset=UTF-8';
        } else {
            $headers[] = 'Content-Type: text/plain; charset=UTF-8';
        }

        return mail($to, $subject, $body, implode("\r\n", $headers));
    }

    public static function sendOrderConfirmation(array $order, array $items): bool
    {
        $subject = 'Buyurtma qabul qilindi - #' . $order['id'];
        
        $body = self::getOrderEmailTemplate($order, $items);
        
        return self::send($order['customer_phone'] . '@example.com', $subject, $body);
    }

    public static function sendOrderStatusUpdate(array $order, string $newStatus): bool
    {
        $statusText = match($newStatus) {
            'paid' => 'To\'landi',
            'preparing' => 'Tayyorlanmoqda',
            'delivering' => 'Yetkazilmoqda',
            'completed' => 'Yakunlandi',
            'cancelled' => 'Bekor qilindi',
            default => ucfirst($newStatus)
        };

        $subject = 'Buyurtma holati yangilandi - #' . $order['id'];
        
        $body = "
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #f8f9fa; padding: 20px; text-align: center; border-radius: 8px; }
                .content { padding: 20px 0; }
                .status { background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 15px 0; }
                .footer { background: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Flavor.uz</h1>
                    <p>Buyurtma holati yangilandi</p>
                </div>
                
                <div class='content'>
                    <h2>Hurmatli mijoz!</h2>
                    <p>Sizning <strong>#" . $order['id'] . "</strong> raqamli buyurtmangizning holati yangilandi.</p>
                    
                    <div class='status'>
                        <h3>Yangi holat: " . $statusText . "</h3>
                    </div>
                    
                    <p><strong>Buyurtma ma'lumotlari:</strong></p>
                    <ul>
                        <li>Buyurtma raqami: #" . $order['id'] . "</li>
                        <li>Jami summa: " . number_format((float)$order['total'], 0, ',', ' ') . " so'm</li>
                        <li>Telefon: " . htmlspecialchars($order['customer_phone']) . "</li>
                        <li>Manzil: " . htmlspecialchars($order['customer_address']) . "</li>
                    </ul>
                </div>
                
                <div class='footer'>
                    <p>Rahmat, Flavor.uz jamoasi</p>
                    <p>Savollar uchun: +998901234567</p>
                </div>
            </div>
        </body>
        </html>";

        return self::send($order['customer_phone'] . '@example.com', $subject, $body);
    }

    private static function getOrderEmailTemplate(array $order, array $items): string
    {
        $itemsHtml = '';
        foreach ($items as $item) {
            $itemsHtml .= "
                <tr>
                    <td>" . htmlspecialchars($item['product_name'] ?? 'Noma\'lum') . "</td>
                    <td>" . (int)$item['quantity'] . "</td>
                    <td>" . number_format((float)$item['price'], 0, ',', ' ') . " so'm</td>
                    <td>" . number_format((float)$item['price'] * (int)$item['quantity'], 0, ',', ' ') . " so'm</td>
                </tr>";
        }

        return "
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #f8f9fa; padding: 20px; text-align: center; border-radius: 8px; }
                .content { padding: 20px 0; }
                table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
                th { background: #f8f9fa; }
                .total { font-weight: bold; font-size: 18px; }
                .footer { background: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Flavor.uz</h1>
                    <p>Buyurtma qabul qilindi</p>
                </div>
                
                <div class='content'>
                    <h2>Hurmatli mijoz!</h2>
                    <p>Sizning buyurtmangiz muvaffaqiyatli qabul qilindi. Tez orada siz bilan bog'lanamiz.</p>
                    
                    <h3>Buyurtma ma'lumotlari:</h3>
                    <ul>
                        <li><strong>Buyurtma raqami:</strong> #" . $order['id'] . "</li>
                        <li><strong>Telefon:</strong> " . htmlspecialchars($order['customer_phone']) . "</li>
                        <li><strong>Manzil:</strong> " . htmlspecialchars($order['customer_address']) . "</li>
                        <li><strong>To'lov usuli:</strong> " . htmlspecialchars($order['payment_method'] ?? 'Naqd') . "</li>
                    </ul>
                    
                    <h3>Buyurtma mahsulotlari:</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Mahsulot</th>
                                <th>Miqdor</th>
                                <th>Narx</th>
                                <th>Jami</th>
                            </tr>
                        </thead>
                        <tbody>
                            " . $itemsHtml . "
                        </tbody>
                    </table>
                    
                    <div class='total'>
                        Jami: " . number_format((float)$order['total'], 0, ',', ' ') . " so'm
                    </div>
                </div>
                
                <div class='footer'>
                    <p>Rahmat, Flavor.uz jamoasi</p>
                    <p>Savollar uchun: +998901234567</p>
                </div>
            </div>
        </body>
        </html>";
    }
}
