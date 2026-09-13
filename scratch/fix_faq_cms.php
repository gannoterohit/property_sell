<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\CmsPage;

// Delete the wrongly created CmsPage with slug 'faq'
// FAQ is managed separately via Settings table (faq_content key)
// at route /admin/pages/faq - NOT in CMS pages
$deleted = CmsPage::where('slug', 'faq')->delete();

echo "Deleted: $deleted CmsPage(s) with slug='faq'\n";
echo "Remaining 'faq' CmsPages: " . CmsPage::where('slug', 'faq')->count() . "\n";
echo "Total CmsPages remaining: " . CmsPage::count() . "\n";
echo "Done! FAQ will no longer appear in /admin/cms-pages list.\n";
