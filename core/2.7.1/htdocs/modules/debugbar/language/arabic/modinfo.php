<?php
/**
 * DebugBar Module - Module Info Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              Richard Griffith <richard@geekwright.com>
 */
// _LANGCODE: ar

define('_MI_DEBUGBAR_NAME', 'DebugBar');
define('_MI_DEBUGBAR_DSC', 'تقارير الأخطاء وتحليل الأداء باستخدام PHP DebugBar');

define('_MI_DEBUGBAR_ENABLE', 'عرض DebugBar');
define('_MI_DEBUGBAR_SMARTYDEBUG', 'تمكين تصحيح Smarty');
define('_MI_DEBUGBAR_FILESDEBUG', 'تمكين تبويب الملفات المضمنة');
define('_MI_DEBUGBAR_FILESDEBUG_DSC', 'عرض جميع ملفات PHP المحملة أثناء الطلب');
define('_MI_DEBUGBAR_SLOWQUERY', 'حد الاستعلام البطيء (ثانية)');
define('_MI_DEBUGBAR_SLOWQUERY_DSC', 'الاستعلامات الأبطأ من هذا يتم تمييزها باللون الأحمر (مثل 0.05 = 50 ملي ثانية)');

define('_MI_DEBUGBAR_QUERYMODE',      'تسجيل الاستعلامات');
define('_MI_DEBUGBAR_QUERYMODE_DSC',  'عرض جميع الاستعلامات، أو الاستعلامات البطيئة والأخطاء فقط');
define('_MI_DEBUGBAR_QUERYMODE_ALL',  'جميع الاستعلامات');
define('_MI_DEBUGBAR_QUERYMODE_SLOW', 'البطيئة والأخطاء فقط');

define('_MI_DEBUGBAR_RAY_ENABLE', 'تمكين تكامل Ray');
define('_MI_DEBUGBAR_RAY_ENABLE_DSC', 'إرسال بيانات التصحيح إلى تطبيق Ray (يتطلب spatie/ray أو spatie/global-ray)');

define('_MI_DEBUGBAR_ADMENU1', 'الرئيسية');
define('_MI_DEBUGBAR_MENU_ABOUT', 'حول');

//Help
\define('_MI_DEBUGBAR_DIRNAME', basename(dirname(__DIR__, 2)));
\define('_MI_DEBUGBAR_HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
\define('_MI_DEBUGBAR_BACK_2_ADMIN', 'العودة إلى إدارة ');
\define('_MI_DEBUGBAR_OVERVIEW', 'نظرة عامة');

//help multipage
\define('_MI_DEBUGBAR_DISCLAIMER', 'إخلاء المسؤولية');
\define('_MI_DEBUGBAR_LICENSE', 'الترخيص');
\define('_MI_DEBUGBAR_SUPPORT', 'الدعم');
