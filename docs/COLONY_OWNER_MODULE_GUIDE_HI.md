# ApnaNest Colony Owner — Step-by-Step Working Flow

**Yeh guide local repository ke code ko padhkar banayi gayi hai.** Ismein Colony Owner module ka account setup se buyer enquiry follow-up tak ka flow samjhaya hai. Code mein route/controller hona live email, storage ya kisi doosre database par feature verify hone ka proof nahi hai.

## 1. Colony Owner module ka purpose

Colony Owner ek alag account role hai: `users.role = colony_owner`. Is role se project/developer apni colony ya township ki information ApnaNest par submit karta hai. Admin project check karke approve ya reject karta hai. Approved project public page par dikhta hai; buyers enquiry bhejte hain; owner un enquiries par follow-up karta hai.

Is module mein plot booking, reservation, online payment, sale transaction ya booking confirmation nahi hota. Yeh project promotion aur enquiry management ka module hai.

## 2. Pura flow ek nazar mein

```text
Signup par “manage property/project” chuno
        ↓
“Project / colony manager” role chuno
        ↓
Email verification aur account login
        ↓
Colony Owner dashboard
        ↓
Project details bhar kar colony submit
        ↓
Colony save: pending_verification + not verified
        ↓
Admin review
   ↙ approve                    ↘ reject with reason
Public listing/page              Owner correction karke resubmit
        ↓                          ↓
Buyer enquiry                 Wapas pending admin review
        ↓
Owner leads mein enquiry → status/notes → follow-up/export
```

Account active hona aur colony approved hona alag baatein hain. Owner login kar sakta hai, jabki uski colony abhi pending ya rejected ho sakti hai.

## 3. Step 1 — Account registration aur login

1. User `/register` kholta hai.
2. “I manage property or a project” path chunta hai.
3. Management roles mein “Project / colony manager” chunta hai. Registration par Colony Owner role tabhi dikhna chahiye jab Colonies module enabled ho.
4. Naam, email, optional phone aur baaki required details submit karta hai.
5. Email verification/OTP flow complete karke account login karta hai.
6. Account ka role `colony_owner` hota hai; login ke baad workspace `/colony-owner/dashboard` se chalta hai.

Web owner routes `auth` aur `role:colony_owner` middleware ke andar hain. Isliye sirf login kaafi nahi; account ka role bhi Colony Owner hona chahiye. API owner routes mein `auth:sanctum` aur wahi role check hai.

## 4. Step 2 — Dashboard aur profile

Dashboard owner ke apne colonies ka summary dikhata hai, jaise total, active, pending/rejected, views aur leads. Queries logged-in owner ke `user_id` se filter hoti hain.

Profile page account ka naam/phone update karne ke liye hai. Profile update se colony approval status nahi badalta.

My Colonies list owner ki apni entries dikhati hai. Pending, rejected, active/inactive jaise statuses se pata chalta hai ki agla action kya hai. Rejected colony ka rejection reason owner ko correction ke liye dikhaya jata hai.

## 5. Step 3 — Nayi colony banana aur submit karna

Owner “Add Colony” form/API mein project ki jaankari deta hai. Form mein aam taur par yeh groups hote hain:

- **Project:** naam, tagline, project type, developer aur description.
- **Location:** city, state, locality, address, landmark, PIN code/map details.
- **Scale/price:** area, units/plots, size range, price aur possession details.
- **Project features:** amenities, highlights, infrastructure, approvals aur configurations.
- **Contact:** contact person aur developer contact details.
- **Media:** cover image, layout/naksha, gallery, floor plans, logo, PDF brochure aur video URL.

Submit par server current logged-in owner ki ID khud `colonies.user_id` mein set karta hai; client se aayi kisi aur owner ID par bharosa nahi hota. Colony row mein status `pending_verification`, `is_verified = false` aur verification state pending hoti hai. Admin ko notification bhejne ki koshish aur activity log bhi hota hai.

Kuch fields/formats web aur API validation mein alag ho sakte hain. Video field URL hai; video file upload/transcoding nahi. Brochure private storage disk par save hota hai. Cover/layout/gallery jaise display assets public media disk par ho sakte hain.

## 6. Step 4 — Owner colony ko edit ya delete kare

### Edit

Server pehle check karta hai ki colony ka `user_id` current owner ke account se match karta hai. Doosre owner ki colony ka ID badal kar edit nahi ki ja sakti.

- Pending colony ko edit karne par woh pending hi rehti hai; owner edit karke publish nahi kar sakta.
- Rejected colony edit karna resubmission maana jata hai. Rejection reason aur purane approval metadata clear hote hain; colony phir `pending_verification` mein jaati hai.
- Approved colony ki owner-side edit usse nayi colony ki tarah public nahi karti. Owner unapproved/inactive colony ko edit se active nahi kar sakta.
- Approved owner apni colony ko draft/sold-out jaise allowed states mein badal sakta hai; admin ke pause/inactive status ko owner khud reactivate nahi kar sakta.

### Delete

Owner sirf apni colony delete kar sakta hai. Agar us colony se `rooms` (property listings) linked hain to delete roka jata hai aur pehle listings ko delete/reassign karna padta hai. Allowed deletion mein colony soft-delete hoti hai; database row turant hard-delete nahi hoti. Media cleanup bhi hota hai. Enquiries soft-delete ke saath automatically erase nahi hoti.

## 7. Step 5 — Admin review, approval ya rejection

Admin workspace mein colony submissions dekhta hai. Admin/staff requests par permission middleware chalta hai; restricted staff ko `HasStaffScope` se assigned cities/colonies tak hi data milna chahiye. Super Admin authorized full access rakhta hai.

### Approval

Dedicated approve action sirf pending, abhi tak unverified colony ko approve karta hai. Approval ke baad yeh fields set hote hain:

```text
status = active
is_verified = true
verification_status = verified
approved_by / approved_at = admin aur waqt
verified_by / verified_at = admin aur waqt
```

Ordinary create/edit se approval nahi milta; uske liye alag `colonies.approve` permission/action hai.

### Rejection

Admin rejection reason required deta hai. Colony rejected aur unverified hoti hai; approval metadata clear hota hai. Reason `rejection_reason` mein save karke owner dashboard/edit flow mein dikhaya jata hai.

Owner correction karke save kare to colony dobara pending review mein aati hai. Admin approval ke bina woh public nahi hoti.

### Pause aur resume

Admin approved colony ko inactive/pause kar sakta hai. Public access band ho jata hai. Resume sirf colony ki verified state sahi hone par active karta hai. Yeh moderation control hai, booking ya sale control nahi.

## 8. Step 6 — Approved colony public kaise hoti hai

Public colony web URL `/colony/{slug}` hai. Listing, detail, brochure, linked properties aur buyer enquiry ke liye server module aur colony ki visibility dobara check karta hai. Public dikhne ke liye yeh sab conditions saath sahi honi chahiye:

1. Colonies module enabled ho.
2. `status = active` ho.
3. `is_verified = true` ho.
4. `verification_status = verified` ho.

Pending, rejected, inactive, suspended ya unverified colony public listing/detail/enquiry ke liye eligible nahi hoti. Owner apni colony preview kar sakta hai; doosre owner ko private preview nahi milna chahiye. Admin preview permission aur staff scope ke adheen hota hai. Private preview pages ko `noindex` rakhna chahiye.

Public colony page project info/media aur optional linked property cards dikha sakta hai. `rooms.colony_id` listing ko colony se jodta hai; yeh plot reservation ya sale record nahi hai.

## 9. Step 7 — Buyer enquiry kaise owner tak pahunchti hai

1. Buyer public approved colony page ya public API se enquiry submit karta hai.
2. Enquiry endpoint submit se pehle module aur colony public visibility check karta hai; hidden/pending colony par enquiry accept nahi honi chahiye.
3. Valid enquiry `colony_enquiries` table mein save hoti hai. Ismein `colony_id` required link, buyer ka naam/phone, optional email, message/intent aur optional authenticated buyer `user_id` ho sakta hai. Guest buyer ka `user_id` null reh sakta hai.
4. Enquiry/lead count update aur notification bhejne ki koshish hoti hai. Public form routes par throttling configured hai.
5. Owner Leads page/API pehle owner ki colony IDs nikalte hain, phir unhi colonies ki enquiries dikhate hain. Kisi aur owner ke colony ID se doosre owner ke leads nahi milne chahiye.

Buyer phone/email personal information hai. Admin/staff ke leads, details aur exports par lead permissions aur colony staff scope lagu hone chahiye.

## 10. Step 8 — Leads par follow-up

Owner leads ko colony, status aur search ke hisaab se filter kar sakta hai. Owner status update/notes karta hai aur filtered leads CSV export kar sakta hai.

Canonical lead statuses:

| Status | Matlab |
|---|---|
| `new` | Nayi enquiry; follow-up abhi darj nahi hua. |
| `contacted` | Buyer se sampark kiya. |
| `site_visit_scheduled` | Site visit schedule hui. |
| `converted` | Lead ko follow-up ke liye successful mark kiya. |
| `lost` | Lead aage nahi badhi. |

Purani rows mein `interested` ya `visit_scheduled` status ho sakta hai; model unhe read/filter par canonical values se map karta hai. `converted` ka matlab booking, payment, registry ya sale complete hona nahi hai.

CSV export mein spreadsheet formula injection se bachne ke liye unsafe cell values neutralize kiye jate hain. Export owner ke apne leads tak limited hona chahiye.

## 11. Database mein mukhya links

```mermaid
erDiagram
    USERS ||--o{ COLONIES : "colonies.user_id owner"
    COLONIES ||--o{ COLONY_ENQUIRIES : "colony_enquiries.colony_id"
    USERS o|--o{ COLONY_ENQUIRIES : "optional buyer user_id"
    CITIES o|--o{ COLONIES : "optional city_id"
    COLONIES o|--o{ ROOMS : "optional rooms.colony_id"
```

- **`users`:** Colony Owner account bhi yahin hai; alag owner identity table nahi. Role `colony_owner` hai.
- **`colonies`:** project details, owner `user_id`, status/verification, media paths aur public slug yahan hain.
- **`colony_enquiries`:** buyer lead aur uska colony link yahan hai. Buyer account optional hai.
- **`rooms`:** existing rent/sell property listing ka optional colony link. Yeh Broker account ko Colony Owner features nahi deta.

## 12. Web, API aur Broker separation

Web Colony Owner routes `routes/colony-owner.php` mein `/colony-owner/...` prefix par hain. API routes `routes/api/v1/colony-owner.php` mein `/api/v1/colony-owner/...` par hain aur Sanctum token mangte hain. Dono mein owner role aur record ownership check hona chahiye. API response format aur kuch validation limits web se alag ho sakti hain.

Broker role ko Colony Owner routes ka access nahi milta. Colony ownership `colonies.user_id` se hoti hai; enquiry owner ko uski colony IDs se milti hai. Broker-Rent/Sell features alag hain. Colony module kisi broker ko owner ke roop mein colony edit karne ka adhikar nahi deta.

## 13. Colonies module ON/OFF

`module_colonies_enabled` setting public colony display/enquiry aur owner colony workflow ko control karti hai. OFF par owner CRUD ke relevant actions aur public pages/API band hote hain. Is toggle se colony ya enquiry database records delete nahi hote. Koi route jo dashboard redirect karta hai aur koi API jo error/404 deta hai, user ko alag response de sakte hain.

## 14. Zaroori boundaries aur verification notes

- Yeh code flow ka guide hai, live/manual end-to-end test ka certificate nahi.
- Migration files hona is baat ka proof nahi ki har local database par woh run ho chuki hain. Current DB status `php artisan migrate:status` aur schema se alag verify hota hai.
- Public display images aur private brochure alag storage behavior rakhte hain. Purane brochure files public disk par ho sakte hain; server configuration aur historic files ko separately verify karna hota hai.
- Colony aur enquiry records ko bina backup/reset ke delete nahi karna chahiye. Soft delete ka matlab row/history database mein rehti hai.
- Module project promotion, information aur leads ke liye hai. Booking, payment, reservation aur sale lifecycle is flow ka hissa nahi.

## 15. Important code locations

| Flow | Main files |
|---|---|
| Signup UI | `resources/views/auth/register.blade.php` |
| Colony Owner web routes/controller | `routes/colony-owner.php`, `app/Http/Controllers/ColonyOwner/ColonyOwnerController.php` |
| Colony Owner API routes/controller | `routes/api/v1/colony-owner.php`, `app/Http/Controllers/Api/ApiColonyOwnerController.php` |
| Admin review and leads | `routes/admin.php`, `app/Http/Controllers/Admin/ColonyController.php`, `app/Http/Middleware/AdminPermission.php` |
| Owner account admin | `app/Http/Controllers/Admin/ColonyOwnerController.php` |
| Public colony page/API | `app/Http/Controllers/ColonyController.php`, `app/Http/Controllers/Api/ApiColonyController.php`, `routes/api/v1/public.php` |
| Data and owner/media rules | `app/Models/Colony.php`, `app/Models/ColonyEnquiry.php`, `app/Services/ColonyMediaService.php` |
| Schema | `database/migrations/` mein colonies aur colony enquiries se sambandhit migrations |

## 16. Ek line mein poora kaam

**Colony Owner account banao → apne `user_id` ke saath project submit karo → admin approval ka wait karo → verified active colony public hoti hai → buyer enquiry colony se link hoti hai → owner apne leads par status/notes ke saath follow-up karta hai.**
