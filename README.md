# WooCommerce Türkiye Hız & B2B Checkout Snippets

Türkiye'deki WordPress ve WooCommerce mağazalarında **Core Web Vitals (LCP / INP / TTFB)** skorlarını iyileştirmek ve B2B/kurumsal fatura süreçlerini sadeleştirmek için [Nosa Dijital](https://nosadijital.com/) tarafından hazırlanan, eklentisiz ve HPOS uyumlu PHP snippet koleksiyonu.

---

## İçerik

| Dosya | Ne İşe Yarar? |
| :--- | :--- |
| `snippets/disable-cart-fragments-non-shop.php` | Mağaza dışı sayfalarda (`ana sayfa`, `blog`, `kurumsal`) ağır `wc-cart-fragments` AJAX isteğini kapatarak TTFB ve mobil TBT yükünü düşürür. |
| `snippets/cleanup-wp-head-and-emojis.php` | Kullanılmayan WordPress emoji scriptlerini, RSD/WLW, `wp_generator` ve gereksiz `<head>` etiketlerini temizler. |
| `snippets/tr-checkout-tax-fields.php` | WooCommerce ödeme ekranına **Vergi Dairesi** ve **Vergi No / T.C. Kimlik No** alanlarını ekler ve HPOS (`$order->update_meta_data`) uyumlu kaydeder. |

## Kurulum

İlgili PHP dosyasındaki kodu alt temanızın (`child-theme`) `functions.php` dosyasına veya özel bir `mu-plugin` dosyasına ekleyebilirsiniz. Canlı siteden önce staging ortamında test etmeniz önerilir.

---

## Kurumsal Performans & Entegrasyon Çözümleri

Daha kapsamlı veritabanı optimizasyonu, özel tema geliştirme veya pazaryeri/ERP senkronizasyonu için:

* [WordPress & WooCommerce Hız Optimizasyonu (Core Web Vitals)](https://nosadijital.com/kurumsal-wordpress-hiz-optimizasyonu/)
* [WooCommerce Trendyol Çift Yönlü Stok & Sipariş Entegrasyonu](https://nosadijital.com/e-ticaret-altyapilari/woocommerce-trendyol-stok-entegrasyonu/)
* [ikas vs Ticimax vs WooCommerce (2026) Teknik Karşılaştırması](https://nosadijital.com/e-ticaret-altyapilari/ikas-ticimax-woocommerce-karsilastirma/)
* [WooCommerce Logo, Mikro & Netsis ERP Entegrasyonu](https://nosadijital.com/e-ticaret-altyapilari/woocommerce-logo-mikro-netsis-erp-entegrasyonu/)

**Lisans:** MIT — [Nosa Dijital](https://nosadijital.com/)
