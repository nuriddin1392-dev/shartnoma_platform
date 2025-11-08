<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PdfTemplate; // <-- Modelni import qilamiz

class PdfTemplateSeeder extends Seeder
{
    /**
     * Ma'lumotlar bazasini 2 ta asosiy shablon bilan to'ldirish.
     */
    public function run(): void
    {
        // 1. 576 SOATLIK SHABLON
        PdfTemplate::create([
            'template_name' => '576 Soatlik Standart Shablon',
            'body_content' => '<div style="line-height: 1.6; text-align: justify;">
<h3 style="margin: 0px; font-weight: bold; text-align: center;">QAYTA TAYYORLASH KURSIDA O&lsquo;QITISH VA/YOKI YAKUNIY SINOVLARINI TOPSHIRISH TO&lsquo;G&lsquo;RISIDA SHARTNOMA</h3>
<p style="margin: 5px 0px 0px; text-align: center;"><span style="border-bottom: 1px solid #000; padding: 0 30px;">[contract_number]/[current_year] </span>- son</p>
<table style="width: 100%; margin-bottom: 10px;">
<tbody>
<tr>
<td style="text-align: left; border: 0;"><strong>Toshkent shahri</strong></td>
<td style="text-align: right; border: 0;"><strong>[current_date_dmy]y.</strong></td>
</tr>
</tbody>
</table>
</div>
<div style="text-align: justify;">
<p style="text-indent: 40px;">O&lsquo;zbekiston Respublikasi Vazirlar Mahkamasining 2024-yil 20-dekabrdagi &ldquo;Maktabgacha va maktab ta&rsquo;limi xodimlarining uzluksiz kasbiy rivojlantirish tizimini takomillashtirish to&lsquo;g&lsquo;risida&rdquo;gi 867-son qaroriga asosan Maktabgacha ta&rsquo;lim tashkilotlari direktor va mutaxassislarini qayta tayyorlash va ularning malakasini oshirish instituti (keyingi o&lsquo;rinlarda Institut deb yuritiladi) nomidan Nizom asosida harakat qiluvchi Rektor <strong>ABDULLAYEVA NAFISA SHAVKATOVNA</strong> bir tomondan va talabgor fuqaro <strong>[full_name]</strong>&nbsp;(keyingi o&lsquo;rinlarda tinglovchi deb yuritiladi) ikkinchi tomondan (birgalikda &ldquo;tomonlar&rdquo; deb yuritiladi) mazkur shartnomani (keyingi o&lsquo;rinlarda &ldquo;shartnoma&rdquo; deb yuritiladi) quyidagilar haqida tuzdi:</p>
<h4 style="text-align: center;">1. SHARTNOMANING HUQUQIY ASOSI</h4>
<p style="text-indent: 40px;">1.1. Qayta tayyorlash oʻquv kursida oʻqish va yakuniy sinovlarni tashkil etish Oʻzbekiston Respublikasi Vazirlar Mahkamasining 2024-yil 20-dekabrdagi &ldquo;Maktabgacha va maktab taʼlimi xodimlarining uzluksiz kasbiy rivojlantirish tizimini takomillashtirish toʻgʻrisida&rdquo; 867-son qarori, Oʻzbekiston Respublikasi Maktabgacha va maktab taʼlimi vazirining 2025-yil 30 sentabrdagi &ldquo;Pedagog kadrlarni qayta tayyorlash va malaka oshirishga doir me&rsquo;yoriy hujjatlarni takomillashtirish to&lsquo;g&lsquo;risida&rdquo; 367-sonli buyrugʻi, Institut rektorining tegishli buyruqlari hamda oʻquv jarayonlarini tashkil etishga oid amaldagi meʼyoriy-huquqiy hujjatlarga asosan amalga oshiriladi.</p>
<h4 style="text-align: center;">2. SHARTNOMANING PREDMETI</h4>
<p style="text-indent: 40px;">2.1. Institut &laquo;Tinglovchini&raquo; 576 soatlik (to&lsquo;rt oylik) oʻquv reja va dastur asosida "<strong>[course_name]"</strong> ixtisosligi bo&lsquo;yicha qayta tayyorlash oʻquv kursida oʻqitish va/yoki yakuniy sinovlarni topshirib, mutaxassislik diplomini olish uchun o&lsquo;qitadi.</p>
<h4 style="text-align: center;">3. SHARTNOMANING BAHOSI VA UNI TO&lsquo;LASH SHARTLARI</h4>
<p style="text-indent: 40px;">3.1. Qayta tayyorlash o&lsquo;quv kursida oʻqish va/yoki yakuniy sinovlarni topshirish xarajatlari jami 6 100 000 (olti million bir yuz ming) soʻm 00 tiyinni tashkil etadi.</p>
<p style="text-indent: 40px;">3.2. Qayta tayyorlash oʻquv kursida oʻqish hamda/yoki yakuniy sinovni topshirish uchun shartnomaning 3.1-bandida koʻrsatilgan summa o&lsquo;quv kursi boshlangan kundan boshlab uch bank ish kunida naqd pulsiz shaklda 50 foizi ya&rsquo;ni 3 050 000,0 (uch million ellik ming) so&rsquo;mi oldindan toʻlanadi, qolgan 3 050 000,0 so&lsquo;m qismi shartnoma tuzilgan kundan 2 (ikki) oy ichida institutning byudjetdan tashqari hisob raqamiga pul o&lsquo;tkazish yo&lsquo;li bilan to&lsquo;laydi va to&lsquo;langanlik to&lsquo;g&lsquo;risidagi hujjatlar nusxasini taqdim etadi.</p>
<p style="text-indent: 40px;">3.3. Oʻquv kurslari boshlangan holatda tinglovchi qayta tayyorlash oʻquv kursida oʻqish yoki yakuniy sinovni topshirishdan voz kechgan taqdirda toʻlangan pullar Institut tomonidan Tinglovchiga qaytarilmaydi.</p>
<p style="text-indent: 40px;">3.4. Tinglovchi qayta tayyorlash oʻquv kursidan chetlashtirilgan, yakuniy sinovni topshirish tartibini buzgan taqdirda, shartnoma bir tomonlama bekor qilinadi hamda toʻlangan summa qaytarib berilmaydi.</p>
<p style="text-indent: 40px;">3.5. Qonunchilik hujjatlariga muvofiq ish haqi miqdorlari va shartlari oʻzgargan hollarda shartnomaning 3.1-bandidagi toʻlov summalariga Institut tomonidan bir tomonlama oʻzgartirish kiritilishi mumkin. Bunda tinglovchi tomonidan yozma ravishda xabar qilinadi hamda qoʻshimcha kelishuv taqdim etiladi.</p>
<p style="text-indent: 40px;">3.6. Tinglovchi qonunchilik hujjatlariga muvofiq ish haqi miqdorlari va shartlari oʻzgarganligidan kelib chiqqan holda shartnoma summasiga kiritilayotgan oʻzgarishlar toʻgʻrisida qoʻshimcha kelishuvni imzolashdan bosh tortgan taqdirda Shartnoma, Institut tomonidan bir tomonlama bekor qilinishi mumkin.</p>
<h4 style="text-align: center;">4. INSTITUTNING HUQUQ VA MAJBURIYATLARI</h4>
<p style="text-indent: 40px;">4.1. Institut quyidagi huquqlarga ega:</p>
<p style="text-indent: 40px;">- Tinglovchidan Institut ichki-tartib qoidalariga rioya etishni talab qilish;</p>
<p style="text-indent: 40px;">- shartnoma shartlariga muvofiq toʻlov summalarini belgilangan tartibda toʻlashni talab etish;</p>
<p style="text-indent: 40px;">- shartnoma shartlari buzilgan taqdirda sharnomani bir tomonlama bekor qilish, tinglovchini qayta tayyorlash oʻquv kursidan chetlashtirish va yakuniy sinovga qoʻymaslik;</p>
<p style="text-indent: 40px;">- shartnoma va sohani tartibga soluvchi qonunchilik hujjatlari asosida boshqa huquqlarni amalga oshirish.</p>
<p style="text-indent: 40px;">4.2. Institut quyidagi majburiyatlarga ega:</p>
<p style="text-indent: 40px;">- qayta tayyorlash oʻquv kursi toʻgʻrisidagi maʼlumotlarni (oʻquv reja, oʻquv dasturi, dars jadvali, yakuniy sinovlarni oʻtkazish tartibi va yakuniy sinov natijalari) tinglovchiga maʼlum qilish;</p>
<p style="text-indent: 40px;">- qayta tayyorlash oʻquv jarayonini tasdiqlangan oʻquv rejasi, oʻquv dasturi va dars jadvali asosida tashkil etish;</p>
<p style="text-indent: 40px;">- Tinglovchining qonuniy, huquqiy talablarini eʼtiborga olib dasturning bajarilishini taʼminlash;</p>
<p style="text-indent: 40px;">-taʼlimni tashkil etish uchun mehnatni muhofaza qilish va xavfsizlik texnikasi qoidalariga muvofiq xizmat koʻrsatish, oʻquv jarayonini tashkil etish uchun zarur boʻlgan oʻquv-xona jihozlari hamda oʻquv-uslubiy materiallari bilan taʼminlash;</p>
<p style="text-indent: 40px;">- tinglovchi yakuniy sinovda belgilangan ballni toʻplay olmagan taqdirda, unga bir yil ichida navbatdagi bir marotaba yakuniy nazorat sinovida ishtirok etishini taʼminlash;</p>
<p style="text-indent: 40px;">- tinglovchi qayta tayyorlash oʻquv kursini muvoffaqiyatli yakunlagan hamda yakuniy nazorat sinovlaridan 56 %&nbsp; va undan yuqori ballni toʻplagan taqdirda davlat namunasidagi qayta tayyorlash diplomini elektron raqamli imzo bilan tasdiqlangan va QR-kod qoʻyilgan holda elektron shaklda berish;</p>
<p style="text-indent: 40px;">- tinglovchi qayta tayyorlash oʻquv kursidan chetlatilgan taqdirda, unga chetlatish sabablari koʻrsatilgan holda buyruqdan koʻchirma taqdim etish.</p>
<h4 style="text-align: center;">5. TINGLOVCHINING HUQUQ VA MAJBURIYATLARI</h4>
<p style="text-indent: 40px;">5.1. Tinglovchi quyidagi huquqlarga ega:</p>
<p style="text-indent: 40px;">- shartnoma shartlari asosida qayta tayyorlash oʻquv kursida oʻqish hamda yakuniy sinov topshirishni tashkil etilishini talab qilish;</p>
<p style="text-indent: 40px;">- qayta tayyorlash oʻquv kursini hamda yakuniy sinovlarni tashkil etilishini takomilashtirish yuzasidan taklif va tavsiyalar berish;</p>
<p style="text-indent: 40px;">- oʻquv kursni muvaffaqiyatli yakunlab, yakuniy nazorat sinovida belgilangan ballni toʻplagan holda diplomni elektron shaklda maxsus portal orqali yuklab olish;</p>
<p style="text-indent: 40px;">- shartnoma va sohani tartibga soluvchi qonunchilik hujjatlari asosida boshqa huquqlarga ega boʻlish.</p>
<p style="text-indent: 40px;">5.2. Tinglovchi quyidagi majburiyatlarga ega:</p>
<p style="text-indent: 40px;">- shartnomaga asosan oʻquv kursida oʻqish hamda yakuniy nazorat sinovida ishtirok etish uchun mazkur shartnomaning 3.1-bandida koʻrsatilgan miqdordagi shartnoma summasini mazkur shartnomaning 3.2- bandida koʻrsatilgan muddatda toʻlash;</p>
<p style="text-indent: 40px;">- dars mashgʻulotlarini sababsiz qoldirmaslik hamda 36 soatdan ortiq dars mashgʻulotlari sababsiz qoldirilgan taqdirda oʻquv kursidan chetlashtirilishini &nbsp;bilishi va eʼtiroz bildirmasligini inobatga olish;</p>
<p style="text-indent: 40px;">- yakuniy sinov jarayonida belgilangan tartibga (normativ-huquqiy hujjatlar, maʼlumot va maxsus adabiyotlardan foydalanmaslik, soʻzlashmaslik, oʻzaro axborot almashmaslik, aloqa vositalardan foydalanmaslik, sinov materiallari yoki ularning mazmuniga oid boʻlgan maʼlumotlarni olib chiqmaslik, oshkor qilmaslik va uchinchi shaxslarga har qanday shakllarda bermaslik) amal qilish, yakuniy sinov uchun amaliy topshiriqlarni sifatli va mazmunli tayyorlash;</p>
<p style="text-indent: 40px;">- Oʻzbekiston Respublikasi Vazirlar Mahkamasining 2024-yil 20-dekabrdagi &ldquo;Maktabgacha va maktab taʼlimi xodimlarining uzluksiz kasbiy rivojlantirish tizimini takomillashtirish toʻgʻrisida&rdquo; 867-son qarori, Oʻzbekiston Respublikasi Maktabgacha va maktab taʼlimi vazirining 2025-yil 30-sentabrdagi &ldquo;Pedagog kadrlarni qayta tayyorlash va malaka oshirishga doir me&rsquo;yoriy hujjatlarni takomillashtirish to&lsquo;g&lsquo;risida&rdquo; 367-son buyrugʻi, Institut rektorining tegishli buyruqlari hamda oʻquv jarayonlarini tashkil etishga oid amaldagi meʼyoriy-huquqiy hujjat talablariga, mazkur shartnoma shartlari, Institut ichki tartib qoidalari hamda Institut vakillarining qonuniy talablariga rioya qilish;</p>
<p style="text-indent: 40px;">- Oʻquv jarayoni, maktabgacha taʼlim tashkiloti amaliyoti, muhokama, yakuniy sinov jarayonlarida ochiqlik, oshkoralik va shaffoflikni taʼminlash maqsadida Institut yoki uning vakili tomonidan foto va videoyozuvlarga tasvirga tushirilishiga qarshilik qilmaslik, jarayonlarni toʻgʻridan-toʻgʻri translyatsiya qilinishiga eʼtiroz bildirmaslik;</p>
<p style="text-indent: 40px;">- Qayta tayyorlash oʻquv kursi davomida dars mashgʻulotlari olib boriladigan muassasalarga, &ldquo;Maktabgacha ta&rsquo;lim tashkiloti amaliyoti&rdquo; mashgʻulotlari uchun belgilangan tayanch maktabgacha taʼlim tashkilotlari, kutubxonalarga va oʻquv kursini muvaffaqiyatli bajarish bilan bogʻliq manzillarga oʻz hisobidan borib kelish;</p>
<p style="text-indent: 40px;">- oʻquv rejasi va oʻquv dasturi boʻyicha belgilangan koʻnikmalarni oʻzlashtirish, amaliy topshiriqlarni bajarish va lozim darajada taqdim etish, &ldquo;Tinglovchining amaliyot kundaligi&rdquo;ni belgilangan talabga muvofiq yuritish va rasmiylashtirilgan holda topshirish;</p>
<p style="text-indent: 40px;">- professor-oʻqituvchilar (trenerlar)ning oʻquv kursiga doir topshiriqlarini oʻz vaqtida bajarish va oʻtilgan mashgʻulotlarni oʻzlashtirish hamda yakuniy sinovlarni oʻz vaqtida topshirish;</p>
<p style="text-indent: 40px;">- institut binosi, mol-mulkini va moddiy texnik bazasini ehtiyot qilish hamda asrab-avaylash, shikast yetkazgan taqdirda zararni qoplash.</p>
<h4 style="text-align: center;">6. FORS-MAJOR HOLATLARI</h4>
<p style="text-indent: 40px;">6.1. Ushbu shartnomada belgilangan shartlarni tomonlar qisman yoki toʻliq bajarmasligi tomonlarga bogʻliq boʻlmagan yengilmas kuch (tabiiy ofatlar, yongʻin va boshqalar) taʼsirida, shuningdek qabul qilingan meʼyoriy huquqiy hujjatlar asosida sodir boʻladigan boʻlsa tomonlar javobgarlikdan ozod etiladi.</p>
<p style="text-indent: 40px;">6.2. Mazkur shartnoma boʻyicha majburiyatlarni bajarish muddati yengib boʻlmaydigan kuch holatlari amal qilgan, shuningdek ushbu holatlar yuzaga keltirgan vaqtga mutanosib ravishda uzaytiriladi.</p>
<h4 style="text-align: center;">7. SHARTNOMANI O&lsquo;ZGARTIRISH VA BEKOR QILISH</h4>
<p style="text-indent: 40px;">7.1. Shartnomani oʻzgartirish va bekor qilish tomonlarning oʻzaro kelishuviga asosan yozma ravishda amalga oshiriladi.</p>
<p style="text-indent: 40px;">7.2. Shartnoma quyidagi hollarda institut tomonidan bir taraflama bekor qilinishi mumkin, Tinglovchi:</p>
<p style="text-indent: 40px;">- oʻquv intizomini va ichki tartib-qoidalarni buzganligi uchun;</p>
<p style="text-indent: 40px;">- oʻquv kursidagi dars mashgʻulotlarini uzrli (salomatligi (tibbiy komissiya maʼlumotnomasi asosida), yaqin qarindoshining vafoti) sabablarsiz 36 soat va undan ortiq qoldirgani uchun;</p>
<p style="text-indent: 40px;">- yakuniy sinov topshirish tartibini buzganligi uchun;</p>
<p style="text-indent: 40px;">- tinglovchiga nisbatan sud hukmi asosida jinoiy jazo qoʻllanilgan taqdirda;</p>
<p style="text-indent: 40px;">- vafot etganligi sababli;</p>
<p style="text-indent: 40px;">- qonunchilikda belgilangan boshqa holatlarda.</p>
<p style="text-indent: 40px;">7.3. Agar tinglovchi soxta maʼlumot yoki hujjatlar taqdim etsa, qayta tayyorlash oʻquv kursining har qanday bosqichida shartnoma bir tomonlama institut tomonidan bekor qilinadi va toʻlangan summa tinglovchiga qaytarilmaydi. Bunda oʻqishni muvaffaqiyatli yakunlab, yakuniy sinovlardan muvaffaqiyatli oʻtib, diplom berilganidan keyin soxta maʼlumot yoki hujjatlar taqdim etilganligi maʼlum boʻlgan holda diplom haqiqiy emas deb topiladi va bu toʻgʻrisida tegishli huquqni muhofaza qiluvchi o&lsquo;rganlarga xabar beriladi.</p>
<p style="text-indent: 40px;">7.4. Shartnomani bekor qilishga qaror qilgan tomon ikkinchi tomonga bir hafta oldin yozma ravishda xabar beradi.</p>
<p style="text-indent: 40px;">7.5. Shartnomani muddatidan ilgari bekor qilish tomonlarning kelishuviga koʻra, bunday kelishuvga erishilmagan taqdirda, sudning qaroriga koʻra amalga oshiriladi.</p>
<h4 style="text-align: center;">8. KORRUPSIYAGA QARSHI QO&lsquo;SHIMCHA SHARTLAR</h4>
<p style="text-indent: 40px;">8.1. Taraflar shartnoma tuzishda, shartnomaning amal qilish muddatida va ushbu muddat tugaganidan so&lsquo;ng, shartnoma bilan bog&lsquo;liq korrupsiyaviy harakatlar sodir qilmaslikka kelishib oladi.</p>
<p style="text-indent: 40px;">8.2. Taraflar shartnoma boʻyicha oʻz majburiyatlarini bajarayotganda Oʻzbekiston Respublikasining korrupsiyaga qarshi kurashish toʻgʻrisidagi qonun hujjatlarining talablariga zid keladigan har qanday harakatlarni amalga oshirmaydilar, shu jumladan, pora berishni taklif qilmaydi, vaʼda bermaydi, tovlamachilik qilmaydi, pora sifatida pul toʻlamaydi, bevosita yoki bilvosita pora olishga rozilik bermaydi yoki pora, yaʼni Institut xodimi oʻz xizmat majburiyatlaridan foydalangan holda pora bergan shaxsning manfaatlarini koʻzlab muayyan harakatlarni sodir etishi yoki sodir etmasligi shartligi yoki mumkinligi uchun moddiy qimmatliklarni yoki mulkiy naf olmaydi. Taraflar ushbu harakatlarga yoʻl qoʻymaslik boʻyicha choralar koʻrilishiga kafolat beradi.</p>
<p style="text-indent: 40px;">8.3. Taraflar ular tomonidan shartnoma doirasida jalb qilingan shaxslarning (yordamchi pudratchi tashkilotlar, agentlar va taraflar nazorati ostidagi boshqa shaxslarning) yuqoridagi harakatlarni sodir etmasligi yuzasidan oqilona choralar ko&lsquo;radi.</p>
<p style="text-indent: 40px;">8.4. Taraflar o&lsquo;z nazorati ostida bo&lsquo;lgan va ular nomidan harakat qiladigan shaxslarga korrupsiyaviy harakatlarga yo&lsquo;l qo&lsquo;yib bo&lsquo;lmasligi hamda ularga nisbatan murosasiz munosabatda bo&lsquo;lish shart. Taraflar bunday shaxslardan korrupsiyaviy harakatlarni amalga oshirish uchun vositachi sifatida foydalanmasligi va&nbsp; oddiy kundalik faoliyati jarayonidagi ishlab chiqarish zarurati doirasidan kelib chiqib ishga jalb qilishi shart. Qilgan xizmatlari uchun asossiz ravishda&nbsp; ortiqcha to&lsquo;lovlar amalga oshirish man etiladi.</p>
<p style="text-indent: 40px;">8.5. Taraflar ularning nazorati ostida bo&lsquo;lgan va ular nomidan harakat qiladigan shaxslar tomonidan korrupsiyaga qarshi qo&lsquo;shimcha shartlarda belgilangan majburiyatlar buzilganligi holatlari haqida xabar berilganligi uchun ularga tazyiq o&lsquo;tkazilmasligini kafolatlaydi.</p>
<p style="text-indent: 40px;">8.6. Agar shartnoma boʻyicha bir Taraf Institut xodimining axloqqa toʻgʻri kelmaydigan va ushbu shartnoma yoki Oʻzbekiston Respublikasi qonun hujjatlariga zid keladigan xatti-harakatlariga, shu jumladan, korrupsiyaga oid huquqbuzarlik sodir etishga majburlashdan iborat boʻlgan faktlar duch kelsa, bu haqda quyidagi aloqa kanallaridan biri orqali xabardor qilishi kerak:</p>
<p style="text-indent: 40px;">ishonch telefoni:&nbsp; 55 515 01 22.</p>
<p style="text-indent: 40px;">Telegram-kanali (Maxsus bot: ): https://t.me/mymdomoiuz.</p>
<p style="text-indent: 40px;">Instituning rasmiy veb-saytida (my.mdomoi.uz)&nbsp; joylashtirilgan shakl yoki elektron pochta.</p>
<p style="text-indent: 40px;">Shuningdek ushbu tarafdan ma&rsquo;lum muddat ichida tegishli choralar ko&lsquo;rilishi va amalga oshirilgan ishlar yuzasidan uni xabardor etishini talab qilishi shart. Tarafning bu talabi ikkinchi taraf tomonidan bajarilmagan taqdirda, ushbu taraf shartnomani bir taraflama to&lsquo;xtatib turishga, bekor qilishga hamda zararni to&lsquo;liq qoplab berishni talab qilishga haqli.</p>
<h4 style="text-align: center;">9. BOSHQA SHARTLAR</h4>
<p style="text-indent: 40px;">9.1. Institut tinglovchilarni qayta tayyorlash oʻquv kursida turar joy, transport, ovqatlanish va kundalik yashash bilan bogʻliq sharoitlarni taʼminlash majburiyatini olmaydi.</p>
<h4 style="text-align: center;">10. NIZONI HAL QILISH TARTIBI</h4>
<p style="text-indent: 40px;">10.1. Ushbu shartnomada yoki unga bogʻliq masalalar yuzasidan kelib chiqadigan barcha nizolar tomonlarning muzokaralari orqali hal qilinadi.</p>
<p style="text-indent: 40px;">10.2. Tomonlarning muzokaralari orqali hal qilib boʻlmaydigan nizolar qonunchilik hujjatlarida belgilangan tartibda sud orqali hal qilinadi.</p>
<h4 style="text-align: center;">11. YAKUNLOVCHI QOIDALAR</h4>
<p style="text-indent: 40px;">11.1. Mazkur shartnoma tomonlar oʻrtasida imzolangan kundan boshlab kuchga kiradi va <strong>[current_date_dmy]</strong>&nbsp;yildan <strong>4 oy</strong> muddatga amal qiladi.</p>
<p style="text-indent: 40px;">&nbsp;Bunda shartnoma shartlariga koʻra tomonlarning majburiyatlari toʻliq bajarilmagan holda shartnoma muddati tomonlarning majburiyatlari toʻliq bajarilguniga qadar amalda hisoblanadi.</p>
<p style="text-indent: 40px;">11.2. Shartnoma bir xil yuridik kuchga ega boʻlgan ikki nusxada tuzildi va bir nusxadan tomonlarda saqlanadi.</p>
<p style="text-indent: 40px;">11.3. Shartnomada koʻrsatilmagan boshqa holatlar Oʻzbekiston Respublikasi amaldagi qonunchiligi bilan tartibga solinadi.</p>
<h4 style="text-align: center;">12. TOMONLARNING MANZILLARI VA IMZOLARI</h4>
</div>
<table style="width: 100%; border-collapse: collapse;">
<tbody>
<tr><!-- Institut -->
<td style="width: 50%; vertical-align: top; border: 1px solid #000; padding: 6px;"><strong>Institut</strong> <br>Manzil: Toshkent sh., Yakkasaroy tumani, Yusuf Xos Xojib ko&lsquo;chasi, 64-uy <br>Tel: +998 55 515 01 22 <br>X/R: 2340200030010001010 <br>HKKM "Markaziy Bank", Toshkent sh. <br>Sh.g&lsquo;/r: 400110860262877096200072003 <br>INN: 305 175 585 &nbsp; MFO: 00014 &nbsp; OKONX: 85590 <br>
<div style="position: relative; height: 170px;"><img src="../../../images/muhrvaimzo.png" width="286" height="166"></div>
</td>
<!-- Tinglovchi -->
<td style="width: 50%; vertical-align: top; border: 1px solid #000; padding: 6px;"><strong>Tinglovchi</strong> <br>F.I.SH: [full_name]<br>Pasport (seriyasi va raqami): [passport_details]<br>Doimiy ro&lsquo;yxatda turgan manzili: [address]<br><br>JSHSHIR: [jshshir]<br>Telefon raqam: [phone]</td>
</tr>
</tbody>
</table>',
            'file_name_format' => '[contract_number]_[current_year]_[full_name]',
            'paper_size' => 'A4',
            'orientation' => 'portrait',
            'font_family' => 'TimesNewRoman',
            'font_size' => 14,
            'font_color' => '#000000',
            'heading_color' => '#000000',
        ]);

        // 2. 864 SOATLIK SHABLON
        PdfTemplate::create([
            'template_name' => '864 Soatlik Standart Shablon',
            'body_content' => '<div style="text-align: center; line-height: 1.6;">
<h3 style="margin: 0; font-weight: bold;">QAYTA TAYYORLASH KURSIDA O&lsquo;QITISH VA/YOKI YAKUNIY SINOVLARINI TOPSHIRISH TO&lsquo;G&lsquo;RISIDA SHARTNOMA</h3>
<p style="margin: 5px 0 0 0;"><span style="border-bottom: 1px solid #000; padding: 0 30px;">[contract_number]/[current_year] </span>- son</p>
<table style="width: 100%; margin-bottom: 10px;">
<tbody>
<tr style="height: 20.25px;">
<td style="text-align: left; border: 0px; height: 20.25px;"><strong>Toshkent shahri</strong></td>
<td style="text-align: right; border: 0px; height: 20.25px;"><strong>[current_date_dmy]y.</strong></td>
</tr>
</tbody>
</table>
</div>
<div>
<p style="text-indent: 40px; text-align: justify;">O&lsquo;zbekiston Respublikasi Vazirlar Mahkamasining 2024-yil 20-dekabrdagi &ldquo;Maktabgacha va maktab ta&rsquo;limi xodimlarining uzluksiz kasbiy rivojlantirish tizimini takomillashtirish to&lsquo;g&lsquo;risida&rdquo;gi 867-son qaroriga asosan Maktabgacha ta&rsquo;lim tashkilotlari direktor va mutaxassislarini qayta tayyorlash va ularning malakasini oshirish instituti (keyingi o&lsquo;rinlarda Institut deb yuritiladi) nomidan Nizom asosida harakat qiluvchi Rektor <strong>ABDULLAYEVA NAFISA SHAVKATOVNA</strong> bir tomondan va talabgor fuqaro&nbsp;<strong>[full_name]</strong>&nbsp;(keyingi oʻrinlarda tinglovchi deb yuritiladi) ikkinchi tomondan (birgalikda &ldquo;tomonlar&rdquo; deb yuritiladi) mazkur shartnomani (keyingi oʻrinlarda &ldquo;shartnoma&rdquo; deb yuritiladi) quyidagilar haqida tuzdi:</p>
<h4 style="text-align: justify;">1. SHARTNOMANING HUQUQIY ASOSI</h4>
<p style="text-indent: 40px; text-align: justify;">1.1. Qayta tayyorlash o&lsquo;quv kursida o&lsquo;qish va yakuniy sinovlarini tashkil etish O&lsquo;zbekiston Respublikasi Vazirlar Mahkamasining 2024-yil 20-dekabrdagi &ldquo;Maktabgacha va maktab ta&rsquo;limi xodimlarining uzluksiz kasbiy rivojlantirish tizimini takomillashtirish to&lsquo;g&lsquo;risida&rdquo;gi 867-son qarori, O&lsquo;zbekiston Respublikasi Maktabgacha va maktab ta&rsquo;limi vazirining 2025-yil 30-sentabrdagi &ldquo;Pedagog kadrlarni qayta tayyorlash va malaka oshirishga doir me&rsquo;yoriy hujjatlarni takomillashtirish to&lsquo;g&lsquo;risida&rdquo;gi 367-sonli buyrug&lsquo;i, Institut rektorining tegishli buyrug&lsquo;i hamda o&lsquo;quv jarayonlarini tashkil etishga oid amaldagi me&rsquo;yoriy-huquqiy hujjatlarga asosan amalga oshiriladi.</p>
<h4 style="text-align: justify;">2. SHARTNOMANING PREDMETI</h4>
<p style="text-indent: 40px; text-align: justify;">Institut &laquo;Tinglovchini&raquo; 864 soatlik (olti oylik) oʻquv reja va dastur asosida "<strong>[course_name]"</strong> ixtisosligi bo&lsquo;yicha qayta tayyorlash oʻquv kursida oʻqitish va/yoki yakuniy sinovlarni topshirib, mutaxassislik diplomini uchun o&lsquo;qitadi.</p>
<h4 style="text-align: justify;">3. SHARTNOMANING BAHOSI VA UNI TO&lsquo;LASH SHARTLARI</h4>
<p style="text-indent: 40px; text-align: justify;">3.1. Qayta tayyorlash o&lsquo;quv kursida oʻqish va/yoki yakuniy sinovlarni topshirish xarajatlari jami 8 600 000 (sakkiz million olti yuz ming) soʻm 00 tiyinni tashkil etadi.</p>
<p style="text-indent: 40px; text-align: justify;">3.2. Qayta tayyorlash oʻquv kursida oʻqish hamda/yoki yakuniy sinovni topshirish uchun shartnomaning 3.1-bandida koʻrsatilgan summa o&lsquo;quv kursi boshlangan kundan boshlab uch bank ish kunida naqd pulsiz shaklda 50 foizi ya&rsquo;ni 4 300 000,0 (to&lsquo;rt million uch yuz ming) so&rsquo;mi oldindan toʻlanadi, qolgan 4 300 000,0 so&lsquo;m qismi shartnoma tuzilgan kundan 2 (ikki) oy ichida institutning byudjetdan tashqari hisob raqamiga pul o&lsquo;tkazish yo&lsquo;li bilan to&lsquo;laydi va to&lsquo;langanlik to&lsquo;g&lsquo;risidagi hujjatlar nusxasini taqdim etadi.</p>
<p style="text-indent: 40px; text-align: justify;">3.3. Oʻquv kurslari boshlangan holatda tinglovchi qayta tayyorlash oʻquv kursida oʻqish yoki yakuniy sinovni topshirishdan voz kechgan taqdirda toʻlangan pullar Institut tomonidan Tinglovchiga qaytarilmaydi.</p>
<p style="text-indent: 40px; text-align: justify;">3.4. Tinglovchi qayta tayyorlash oʻquv kursidan chetlashtirilgan, yakuniy sinovni topshirish tartibini buzgan taqdirda, shartnoma bir tomonlama bekor qilinadi hamda toʻlangan summa qaytarib berilmaydi.</p>
<p style="text-indent: 40px; text-align: justify;">3.5. Qonunchilik hujjatlariga muvofiq ish haqi miqdorlari va shartlari oʻzgargan hollarda shartnomaning 3.1-bandidagi toʻlov summalariga Institut tomonidan bir tomonlama oʻzgartirish kiritilishi mumkin. Bunda tinglovchi tomonidan yozma ravishda xabar qilinadi hamda qoʻshimcha kelishuv taqdim etiladi.</p>
<p style="text-indent: 40px; text-align: justify;">3.6. Tinglovchi qonunchilik hujjatlariga muvofiq ish haqi miqdorlari va shartlari oʻzgarganligidan kelib chiqqan holda shartnoma summasiga kiritilayotgan oʻzgarishlar toʻgʻrisida qoʻshimcha kelishuvni imzolashdan bosh tortgan taqdirda Shartnoma, Institut tomonidan bir tomonlama bekor qilinishi mumkin.</p>
<h4 style="text-align: justify;">4. INSTITUTNING HUQUQ VA MAJBURIYATLARI</h4>
<p style="text-indent: 40px; text-align: justify;">4.1. Institut quyidagi huquqlarga ega:</p>
<p style="text-indent: 40px; text-align: justify;">- Tinglovchidan Institut ichki-tartib qoidalariga rioya etishni talab qilish;</p>
<p style="text-indent: 40px; text-align: justify;">- shartnoma shartlariga muvofiq toʻlov summalarini belgilangan tartibda toʻlashni talab etish;</p>
<p style="text-indent: 40px; text-align: justify;">- shartnoma shartlari buzilgan taqdirda sharnomani bir tomonlama bekor qilish, tinglovchini qayta tayyorlash oʻquv kursidan chetlashtirish va yakuniy sinovga qoʻymaslik;</p>
<p style="text-indent: 40px; text-align: justify;">- shartnoma va sohani tartibga soluvchi qonunchilik hujjatlari asosida boshqa huquqlarni amalga oshirish.</p>
<p style="text-indent: 40px; text-align: justify;">4.2. Institut quyidagi majburiyatlarga ega:</p>
<p style="text-indent: 40px; text-align: justify;">- qayta tayyorlash oʻquv kursi toʻgʻrisidagi maʼlumotlarni (oʻquv reja, oʻquv dasturi, dars jadvali, yakuniy sinovlarni oʻtkazish tartibi va yakuniy sinov natijalari) tinglovchiga maʼlum qilish;</p>
<p style="text-indent: 40px; text-align: justify;">- qayta tayyorlash oʻquv jarayonini tasdiqlangan oʻquv rejasi, oʻquv dasturi va dars jadvali asosida tashkil etish;</p>
<p style="text-indent: 40px; text-align: justify;">- Tinglovchining qonuniy, huquqiy talablarini eʼtiborga olib dasturning bajarilishini taʼminlash;</p>
<p style="text-indent: 40px; text-align: justify;">-taʼlimni tashkil etish uchun mehnatni muhofaza qilish va xavfsizlik texnikasi qoidalariga muvofiq xizmat koʻrsatish, oʻquv jarayonini tashkil etish uchun zarur boʻlgan oʻquv-xona jihozlari hamda oʻquv-uslubiy materiallari bilan taʼminlash;</p>
<p style="text-indent: 40px; text-align: justify;">- tinglovchi yakuniy sinovda belgilangan ballni toʻplay olmagan taqdirda, unga bir yil ichida navbatdagi bir marotaba yakuniy nazorat sinovida ishtirok etishini taʼminlash;</p>
<p style="text-indent: 40px; text-align: justify;">- tinglovchi qayta tayyorlash oʻquv kursini muvoffaqiyatli yakunlagan hamda yakuniy nazorat sinovlaridan 56 %&nbsp; va undan yuqori ballni toʻplagan taqdirda davlat namunasidagi qayta tayyorlash diplomini elektron raqamli imzo bilan tasdiqlangan va QR-kod qoʻyilgan holda elektron shaklda berish;</p>
<p style="text-indent: 40px; text-align: justify;">- tinglovchi qayta tayyorlash oʻquv kursidan chetlatilgan taqdirda, unga chetlatish sabablari koʻrsatilgan holda buyruqdan koʻchirma taqdim etish.</p>
<h4 style="text-align: justify;">5. TINGLOVCHINING HUQUQ VA MAJBURIYATLARI</h4>
<p style="text-indent: 40px; text-align: justify;">5.1. Tinglovchi quyidagi huquqlarga ega:</p>
<p style="text-indent: 40px; text-align: justify;">- shartnoma shartlari asosida qayta tayyorlash oʻquv kursida oʻqish hamda yakuniy sinov topshirishni tashkil etilishini talab qilish;</p>
<p style="text-indent: 40px; text-align: justify;">- qayta tayyorlash oʻquv kursini hamda yakuniy sinovlarni tashkil etilishini takomilashtirish yuzasidan taklif va tavsiyalar berish;</p>
<p style="text-indent: 40px; text-align: justify;">- oʻquv kursni muvaffaqiyatli yakunlab, yakuniy nazorat sinovida belgilangan ballni toʻplagan holda diplomni elektron shaklda maxsus portal orqali yuklab olish;</p>
<p style="text-indent: 40px; text-align: justify;">- shartnoma va sohani tartibga soluvchi qonunchilik hujjatlari asosida boshqa huquqlarga ega boʻlish.</p>
<p style="text-indent: 40px; text-align: justify;">5.2. Tinglovchi quyidagi majburiyatlarga ega:</p>
<p style="text-indent: 40px; text-align: justify;">- shartnomaga asosan oʻquv kursida oʻqish hamda yakuniy nazorat sinovida ishtirok etish uchun mazkur shartnomaning 3.1-bandida koʻrsatilgan miqdordagi shartnoma summasini mazkur shartnomaning 3.2- bandida koʻrsatilgan muddatda toʻlash;</p>
<p style="text-indent: 40px; text-align: justify;">- dars mashgʻulotlarini sababsiz qoldirmaslik hamda 36 soatdan ortiq dars mashgʻulotlari sababsiz qoldirilgan taqdirda oʻquv kursidan chetlashtirilishini &nbsp;bilishi va eʼtiroz bildirmasligini inobatga olish;</p>
<p style="text-indent: 40px; text-align: justify;">- yakuniy sinov jarayonida belgilangan tartibga (normativ-huquqiy hujjatlar, maʼlumot va maxsus adabiyotlardan foydalanmaslik, soʻzlashmaslik, oʻzaro axborot almashmaslik, aloqa vositalardan foydalanmaslik, sinov materiallari yoki ularning mazmuniga oid boʻlgan maʼlumotlarni olib chiqmaslik, oshkor qilmaslik va uchinchi shaxslarga har qanday shakllarda bermaslik) amal qilish, yakuniy sinov uchun amaliy topshiriqlarni sifatli va mazmunli tayyorlash;</p>
<p style="text-indent: 40px; text-align: justify;">- Oʻzbekiston Respublikasi Vazirlar Mahkamasining 2024-yil 20-dekabrdagi &ldquo;Maktabgacha va maktab taʼlimi xodimlarining uzluksiz kasbiy rivojlantirish tizimini takomillashtirish toʻgʻrisida&rdquo; 867-son qarori, Oʻzbekiston Respublikasi Maktabgacha va maktab taʼlimi vazirining 2025-yil 30-sentabrdagi &ldquo;Pedagog kadrlarni qayta tayyorlash va malaka oshirishga doir me&rsquo;yoriy hujjatlarni takomillashtirish to&lsquo;g&lsquo;risida&rdquo; 367-son buyrugʻi, Institut rektorining tegishli buyruqlari hamda oʻquv jarayonlarini tashkil etishga oid amaldagi meʼyoriy-huquqiy hujjat talablariga, mazkur shartnoma shartlari, Institut ichki tartib qoidalari hamda Institut vakillarining qonuniy talablariga rioya qilish;</p>
<p style="text-indent: 40px; text-align: justify;">- Oʻquv jarayoni, maktabgacha taʼlim tashkiloti amaliyoti, muhokama, yakuniy sinov jarayonlarida ochiqlik, oshkoralik va shaffoflikni taʼminlash maqsadida Institut yoki uning vakili tomonidan foto va videoyozuvlarga tasvirga tushirilishiga qarshilik qilmaslik, jarayonlarni toʻgʻridan-toʻgʻri translyatsiya qilinishiga eʼtiroz bildirmaslik;</p>
<p style="text-indent: 40px; text-align: justify;">- Qayta tayyorlash oʻquv kursi davomida dars mashgʻulotlari olib boriladigan muassasalarga, &ldquo;Maktabgacha ta&rsquo;lim tashkiloti amaliyoti&rdquo; mashgʻulotlari uchun belgilangan tayanch maktabgacha taʼlim tashkilotlari, kutubxonalarga va oʻquv kursini muvaffaqiyatli bajarish bilan bogʻliq manzillarga oʻz hisobidan borib kelish;</p>
<p style="text-indent: 40px; text-align: justify;">- oʻquv rejasi va oʻquv dasturi boʻyicha belgilangan koʻnikmalarni oʻzlashtirish, amaliy topshiriqlarni bajarish va lozim darajada taqdim etish, &ldquo;Tinglovchining amaliyot kundaligi&rdquo;ni belgilangan talabga muvofiq yuritish va rasmiylashtirilgan holda topshirish;</p>
<p style="text-indent: 40px; text-align: justify;">- professor-oʻqituvchilar (trenerlar)ning oʻquv kursiga doir topshiriqlarini oʻz vaqtida bajarish va oʻtilgan mashgʻulotlarni oʻzlashtirish hamda yakuniy sinovlarni oʻz vaqtida topshirish;</p>
<p style="text-indent: 40px; text-align: justify;">- institut binosi, mol-mulkini va moddiy texnik bazasini ehtiyot qilish hamda asrab-avaylash, shikast yetkazgan taqdirda zararni qoplash.</p>
<h4 style="text-align: justify;">6. FORS-MAJOR HOLATLARI</h4>
<p style="text-indent: 40px; text-align: justify;">6.1. Ushbu shartnomada belgilangan shartlarni tomonlar qisman yoki toʻliq bajarmasligi tomonlarga bogʻliq boʻlmagan yengilmas kuch (tabiiy ofatlar, yongʻin va boshqalar) taʼsirida, shuningdek qabul qilingan meʼyoriy huquqiy hujjatlar asosida sodir boʻladigan boʻlsa tomonlar javobgarlikdan ozod etiladi.</p>
<p style="text-indent: 40px; text-align: justify;">6.2. Mazkur shartnoma boʻyicha majburiyatlarni bajarish muddati yengib boʻlmaydigan kuch holatlari amal qilgan, shuningdek ushbu holatlar yuzaga keltirgan vaqtga mutanosib ravishda uzaytiriladi.</p>
<h4 style="text-align: justify;">7. SHARTNOMANI O&lsquo;ZGARTIRISH VA BEKOR QILISH</h4>
<p style="text-indent: 40px; text-align: justify;">7.1. Shartnomani oʻzgartirish va bekor qilish tomonlarning oʻzaro kelishuviga asosan yozma ravishda amalga oshiriladi.</p>
<p style="text-indent: 40px; text-align: justify;">7.2. Shartnoma quyidagi hollarda institut tomonidan bir taraflama bekor qilinishi mumkin, Tinglovchi:</p>
<p style="text-indent: 40px; text-align: justify;">- oʻquv intizomini va ichki tartib-qoidalarni buzganligi uchun;</p>
<p style="text-indent: 40px; text-align: justify;">- oʻquv kursidagi dars mashgʻulotlarini uzrli (salomatligi (tibbiy komissiya maʼlumotnomasi asosida), yaqin qarindoshining vafoti) sabablarsiz 36 soat va undan ortiq qoldirgani uchun;</p>
<p style="text-indent: 40px; text-align: justify;">- yakuniy sinov topshirish tartibini buzganligi uchun;</p>
<p style="text-indent: 40px; text-align: justify;">- tinglovchiga nisbatan sud hukmi asosida jinoiy jazo qoʻllanilgan taqdirda;</p>
<p style="text-indent: 40px; text-align: justify;">- vafot etganligi sababli;</p>
<p style="text-indent: 40px; text-align: justify;">- qonunchilikda belgilangan boshqa holatlarda.</p>
<p style="text-indent: 40px; text-align: justify;">7.3. Agar tinglovchi soxta maʼlumot yoki hujjatlar taqdim etsa, qayta tayyorlash oʻquv kursining har qanday bosqichida shartnoma bir tomonlama institut tomonidan bekor qilinadi va toʻlangan summa tinglovchiga qaytarilmaydi. Bunda oʻqishni muvaffaqiyatli yakunlab, yakuniy sinovlardan muvaffaqiyatli oʻtib, diplom berilganidan keyin soxta maʼlumot yoki hujjatlar taqdim etilganligi maʼlum boʻlgan holda diplom haqiqiy emas deb topiladi va bu toʻgʻrisida tegishli huquqni muhofaza qiluvchi o&lsquo;rganlarga xabar beriladi.</p>
<p style="text-indent: 40px; text-align: justify;">7.4. Shartnomani bekor qilishga qaror qilgan tomon ikkinchi tomonga bir hafta oldin yozma ravishda xabar beradi.</p>
<p style="text-indent: 40px; text-align: justify;">7.5. Shartnomani muddatidan ilgari bekor qilish tomonlarning kelishuviga koʻra, bunday kelishuvga erishilmagan taqdirda, sudning qaroriga koʻra amalga oshiriladi.</p>
<h4 style="text-align: justify;">8. KORRUPSIYAGA QARSHI QO&lsquo;SHIMCHA SHARTLAR</h4>
<p style="text-indent: 40px; text-align: justify;">8.1. Taraflar shartnoma tuzishda, shartnomaning amal qilish muddatida va ushbu muddat tugaganidan so&lsquo;ng, shartnoma bilan bog&lsquo;liq korrupsiyaviy harakatlar sodir qilmaslikka kelishib oladi.</p>
<p style="text-indent: 40px; text-align: justify;">8.2. Taraflar shartnoma boʻyicha oʻz majburiyatlarini bajarayotganda Oʻzbekiston Respublikasining korrupsiyaga qarshi kurashish toʻgʻrisidagi qonun hujjatlarining talablariga zid keladigan har qanday harakatlarni amalga oshirmaydilar, shu jumladan, pora berishni taklif qilmaydi, vaʼda bermaydi, tovlamachilik qilmaydi, pora sifatida pul toʻlamaydi, bevosita yoki bilvosita pora olishga rozilik bermaydi yoki pora, yaʼni Institut xodimi oʻz xizmat majburiyatlaridan foydalangan holda pora bergan shaxsning manfaatlarini koʻzlab muayyan harakatlarni sodir etishi yoki sodir etmasligi shartligi yoki mumkinligi uchun moddiy qimmatliklarni yoki mulkiy naf olmaydi. Taraflar ushbu harakatlarga yoʻl qoʻymaslik boʻyicha choralar koʻrilishiga kafolat beradi.</p>
<p style="text-indent: 40px; text-align: justify;">8.3. Taraflar ular tomonidan shartnoma doirasida jalb qilingan shaxslarning (yordamchi pudratchi tashkilotlar, agentlar va taraflar nazorati ostidagi boshqa shaxslarning) yuqoridagi harakatlarni sodir etmasligi yuzasidan oqilona choralar ko&lsquo;radi.</p>
<p style="text-indent: 40px; text-align: justify;">8.4. Taraflar o&lsquo;z nazorati ostida bo&lsquo;lgan va ular nomidan harakat qiladigan shaxslarga korrupsiyaviy harakatlarga yo&lsquo;l qo&lsquo;yib bo&lsquo;lmasligi hamda ularga nisbatan murosasiz munosabatda bo&lsquo;lish shart. Taraflar bunday shaxslardan korrupsiyaviy harakatlarni amalga oshirish uchun vositachi sifatida foydalanmasligi va&nbsp; oddiy kundalik faoliyati jarayonidagi ishlab chiqarish zarurati doirasidan kelib chiqib ishga jalb qilishi shart. Qilgan xizmatlari uchun asossiz ravishda&nbsp; ortiqcha to&lsquo;lovlar amalga oshirish man etiladi.</p>
<p style="text-indent: 40px; text-align: justify;">8.5. Taraflar ularning nazorati ostida bo&lsquo;lgan va ular nomidan harakat qiladigan shaxslar tomonidan korrupsiyaga qarshi qo&lsquo;shimcha shartlarda belgilangan majburiyatlar buzilganligi holatlari haqida xabar berilganligi uchun ularga tazyiq o&lsquo;tkazilmasligini kafolatlaydi.</p>
<p style="text-indent: 40px; text-align: justify;">8.6. Agar shartnoma boʻyicha bir Taraf Institut xodimining axloqqa toʻgʻri kelmaydigan va ushbu shartnoma yoki Oʻzbekiston Respublikasi qonun hujjatlariga zid keladigan xatti-harakatlariga, shu jumladan, korrupsiyaga oid huquqbuzarlik sodir etishga majburlashdan iborat boʻlgan faktlar duch kelsa, bu haqda quyidagi aloqa kanallaridan biri orqali xabardor qilishi kerak:</p>
<p style="text-indent: 40px; text-align: justify;">ishonch telefoni:&nbsp; 55&nbsp;515 01 22.</p>
<p style="text-indent: 40px; text-align: justify;">Telegram-kanali (Maxsus bot: ): https://t.me/mymdomoiuz.</p>
<p style="text-indent: 40px; text-align: justify;">Instituning rasmiy veb-saytida (my.mdomoi.uz) &nbsp;joylashtirilgan shakl yoki elektron pochta.</p>
<p style="text-indent: 40px; text-align: justify;">Shuningdek ushbu tarafdan ma&rsquo;lum muddat ichida tegishli choralar ko&lsquo;rilishi va amalga oshirilgan ishlar yuzasidan uni xabardor etishini talab qilishi shart. Tarafning bu talabi ikkinchi taraf tomonidan bajarilmagan taqdirda, ushbu taraf shartnomani bir taraflama to&lsquo;xtatib turishga, bekor qilishga hamda zararni to&lsquo;liq qoplab berishni talab qilishga haqli.</p>
<h4 style="text-align: justify;">9. BOSHQA SHARTLAR</h4>
<p style="text-indent: 40px; text-align: justify;">9.1. Institut tinglovchilarni qayta tayyorlash oʻquv kursida turar joy, transport, ovqatlanish va kundalik yashash bilan bogʻliq sharoitlarni taʼminlash majburiyatini olmaydi.</p>
<h4 style="text-align: justify;">10. NIZONI HAL QILISH TARTIBI</h4>
<p style="text-indent: 40px; text-align: justify;">10.1. Ushbu shartnomada yoki unga bogʻliq masalalar yuzasidan kelib chiqadigan barcha nizolar tomonlarning muzokaralari orqali hal qilinadi.</p>
<p style="text-indent: 40px; text-align: justify;">10.2. Tomonlarning muzokaralari orqali hal qilib boʻlmaydigan nizolar qonunchilik hujjatlarida belgilangan tartibda sud orqali hal qilinadi.</p>
<h4 style="text-align: justify;">11. YAKUNLOVCHI QOIDALAR</h4>
<p style="text-indent: 40px; text-align: justify;">11.1. Mazkur shartnoma tomonlar oʻrtasida imzolangan kundan boshlab kuchga kiradi va <strong>[current_date_dmy]</strong>&nbsp;yildan boshlab <strong>6 oy</strong> muddatga amal qiladi.</p>
<p style="text-indent: 40px; text-align: justify;">Bunda shartnoma shartlariga koʻra tomonlarning majburiyatlari toʻliq bajarilmagan holda shartnoma muddati tomonlarning majburiyatlari toʻliq bajarilguniga qadar amalda hisoblanadi.</p>
<p style="text-indent: 40px; text-align: justify;">11.2. Shartnoma bir xil yuridik kuchga ega boʻlgan ikki nusxada tuzildi va bir nusxadan tomonlarda saqlanadi.</p>
<p style="text-indent: 40px; text-align: justify;">11.3. Shartnomada koʻrsatilmagan boshqa holatlar Oʻzbekiston Respublikasi amaldagi qonunchiligi bilan tartibga solinadi.</p>
<h4 style="text-align: justify;">12. TOMONLARNING MANZILLARI VA IMZOLARI</h4>
</div>
<table style="width: 100%; border-collapse: collapse;">
<tbody>
<tr style="text-align: justify;"><!-- Institut -->
<td style="width: 50%; vertical-align: top; border: 1px solid rgb(0, 0, 0); padding: 6px; text-align: justify;"><strong>Institut</strong><br>Manzil: Toshkent sh., Yakkasaroy tumani, Yusuf Xos Xojib ko&lsquo;chasi, 64-uy<br>Tel: +998 55 515 01 22<br>X/R: 2340200030010001010<br>HKKM "Markaziy Bank", Toshkent sh.<br>Sh.g&lsquo;/r: 400110860262877096200072003<br>INN: 305 175 585 &nbsp; MFO: 00014 &nbsp; OKONX: 85590<br>
<div style="position: relative; height: 170px;"><img src="../../../images/muhrvaimzo.png" width="286" height="166"></div>
</td>
<!-- Tinglovchi -->
<td style="width: 50%; vertical-align: top; border: 1px solid rgb(0, 0, 0); padding: 6px; text-align: justify;"><strong>Tinglovchi</strong><br>F.I.SH: [full_name]<br>Pasport (seriyasi va raqami): [passport_details]<br>Doimiy ro&lsquo;yxatda turgan manzili: [address]<br><br>JSHSHIR: [jshshir]<br>Telefon raqam: [phone]</td>
</tr>
</tbody>
</table>',
            'file_name_format' => '[contract_number]_[current_year]_[full_name]',
            'paper_size' => 'A4',
            'orientation' => 'portrait',
            'font_family' => 'TimesNewRoman',
            'font_size' => 14,
            'font_color' => '#000000',
            'heading_color' => '#000000',
        ]);
    }
}
