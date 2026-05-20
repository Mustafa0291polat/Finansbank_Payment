🚀 Sıfırdan WSL Kurulum ve Çalıştırma Rehberi
Bu rehber, bilgisayarında PHP, Composer veya herhangi bir geliştirme aracı kurulu olmayan kullanıcıların, bu projeyi Windows üzerindeki WSL (Linux) ortamında nasıl sorunsuz bir şekilde çalıştıracağını adım adım anlatmaktadır.

Bölüm 1: Gerekli Araçların Kurulması (Sadece İlk Sefer)
Bilgisayarınızda WSL (Linux) terminalini açın ve sırasıyla aşağıdaki adımları kopyalayıp yapıştırarak çalıştırın:

1. Sistemi Güncelleyin
Önce paket listelerimizi güncelliyoruz:

sudo apt update

2. PHP ve Gerekli Eklentileri Kurun
Laravel projesinin çalışması ve veritabanı bağlantısı için gereken tüm PHP araçlarını tek komutla indiriyoruz:

sudo apt install php php-cli php-mbstring php-xml php-bcmath php-curl php-sqlite3 unzip curl -y

3. Composer'ı Kurun
Projedeki kütüphaneleri indirebilmemiz için gereken Composer aracını kuruyoruz:

curl -sS https://getcomposer.org/installer | php

sudo mv composer.phar /usr/local/bin/composer

4. Ngrok'u Kurun
Banka sunucularının bilgisayarınızla haberleşebilmesi için bağlantı tüneli olan Ngrok'u kuruyoruz:

curl -s https://ngrok-agent.s3.amazonaws.com/ngrok.asc | sudo tee /etc/apt/trusted.gpg.d/ngrok.asc >/dev/null
echo "deb https://ngrok-agent.s3.amazonaws.com buster main" | sudo tee /etc/apt/sources.list.d/ngrok.list
sudo apt update && sudo apt install ngrok -y

(Not: Kurulumdan sonra ngrok.com adresinden ücretsiz bir hesap açıp, size verilen Authtoken'ı terminale ngrok config add-authtoken SIZIN_TOKENINIZ şeklinde girerek hesabınızı bağlamalısınız.)  

Bölüm 2: Projenin İndirilmesi ve Hazırlanması
Araçlarımız hazır. Şimdi projeyi bilgisayarımıza çekip ayarlarını yapıyoruz.  

1. Projeyi İndirin ve Klasöre Girin  

cd Banka-Odeme-Entegrasyon-Sistemi

2. Kütüphaneleri Yükeyin

composer install

3. Ayar Dosyasını Oluşturun
Projenin ortam ayarlarını yapabilmek için örnek dosyayı kopyalıyoruz:

cp .env.example .env
(Kopyaladıktan sonra oluşan bu .env dosyasını bir metin editörüyle açın ve bankanın size verdiği test MERCHANT_ID, TERMINAL_ID, şifre gibi bilgileri ilgili kısımlara doldurun.)

4. Güvenlik Anahtarı Üretin ve Veritabanını Kurun

php artisan key:generate
php artisan migrate
(Ekranda "Veritabanı dosyası yok, oluşturayım mı?" sorusu çıkarsa "Yes" diyerek veya Enter'a basarak onaylayın).

Bölüm 3: Sistemi Ayağa Kaldırma (Her Çalıştırmada Yapılacak)
Artık her şey hazır. Projeyi internete açıp test etmeye başlayabiliriz. Bunun için iki ayrı terminal penceresine ihtiyacımız var.

Terminal 1 (Laravel Sunucusu):
Proje klasöründeyken sistemi başlatın ve bu pencereyi açık bırakın:

php artisan serve

Terminal 2 (Ngrok Tüneli):
Yeni bir WSL penceresi açın ve projenizi dış dünyaya bağlayın:

ngrok http 8000
  
Son Ayar ve Test:

Ngrok terminalinde karşınıza çıkan https://xxxx.ngrok-free.app şeklindeki adresi kopyalayın.

Projenizdeki .env dosyasını açıp APP_URL= kısmına bu adresi yapıştırın.

Ayarların geçerli olması için terminalde şu komutu çalıştırın:

php artisan config:clear

Tebrikler! Tarayıcınızda Ngrok linkinizin sonuna /payment ekleyerek (Örn: https://xxxx.ngrok-free.app/payment) ödeme sistemini kullanmaya başlayabilirsiniz.