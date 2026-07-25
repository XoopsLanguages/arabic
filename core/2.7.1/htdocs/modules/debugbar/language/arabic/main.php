<?php
/**
 * DebugBar Module - Main Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              trabis <lusopoemas@gmail.com>
 * @author              Richard Griffith <richard@geekwright.com>
 */
// _LANGCODE: ar

define('_MD_DEBUGBAR_DEBUG', 'تصحيح');
define('_MD_DEBUGBAR_INCLUDED_FILES', 'الملفات المضمنة');
define('_MD_DEBUGBAR_PHP_VERSION', 'إصدار PHP');
define('_MD_DEBUGBAR_NONE', 'لا شيء');
define('_MD_DEBUGBAR_ERRORS', 'أخطاء');
define('_MD_DEBUGBAR_DEPRECATED', 'مهجور');
define('_MD_DEBUGBAR_QUERIES', 'استعلامات');
define('_MD_DEBUGBAR_BLOCKS', 'كتل');
define('_MD_DEBUGBAR_EXTRA', 'إضافي');
define('_MD_DEBUGBAR_TIMERS', 'مؤقتات');
define('_MD_DEBUGBAR_TIMETOLOAD', '%s استغرق %s ثانية للتحميل.');
define('_MD_DEBUGBAR_TOTAL', 'المجموع');
define('_MD_DEBUGBAR_NOT_CACHED', 'غير مخزن مؤقتاً');
define('_MD_DEBUGBAR_CACHED', 'مخزن مؤقتاً (يتجدد كل %s ثانية)');

// Value display labels (Smarty/DebugBar panels)
define('_MD_DEBUGBAR_EMPTY_STRING', '(سلسلة فارغة)');
define('_MD_DEBUGBAR_NULL', 'NULL');
define('_MD_DEBUGBAR_BOOL_TRUE', 'منطقي صحيح');
define('_MD_DEBUGBAR_BOOL_FALSE', 'خطأ منطقي');

// Extra panel labels
define('_MD_DEBUGBAR_DATABASE_QUERIES', 'استعلامات قاعدة البيانات');
define('_MD_DEBUGBAR_MEMORY_USAGE', 'استخدام الذاكرة');
define('_MD_DEBUGBAR_QUERY_SUMMARY', '%d استعلامات');
define('_MD_DEBUGBAR_QUERY_DUPLICATES', '(%d نسخ مكررة)');
define('_MD_DEBUGBAR_BYTES', '%s بايت');
define('_MD_DEBUGBAR_DB_VERSION', '%s النسخة');

// Query error formatting
define('_MD_DEBUGBAR_QUERY_ERROR', '-- رقم الخطأ: %s رسالة الخطأ: %s');
define('_MD_DEBUGBAR_QUERY_ERROR_RAY', "
-- خطأ #%s: %s");

// Ray labels
define('_MD_DEBUGBAR_RAY_EXCEPTION', 'استثناء');
define('_MD_DEBUGBAR_RAY_QUERY', 'الاستعلام رقم %d');
define('_MD_DEBUGBAR_RAY_DUP', '[DUP x%d]');
define('_MD_DEBUGBAR_RAY_SLOW', 'بطيء');
define('_MD_DEBUGBAR_RAY_BLOCK_CACHED', 'الكتلة (%ds المخزنة مؤقتًا)');
define('_MD_DEBUGBAR_RAY_BLOCK_NOT_CACHED', 'الكتلة (غير مخزنة مؤقتًا)');
define('_MD_DEBUGBAR_RAY_DUMP', 'تفريغ');
define('_MD_DEBUGBAR_RAY_TEMPLATE_CONTEXT', 'سياق القالب');
define('_MD_DEBUGBAR_RAY_NO_VARS', '(لا متغيرات قالب)');
define('_MD_DEBUGBAR_RAY_VARS_COUNT', '%s (%d فار)');

// Install error messages
define('_MD_DEBUGBAR_ERR_DIR_CREATE', 'لم يتم إنشاء الدليل "modules/debugbar/%s".');
define('_MD_DEBUGBAR_ERR_DIR_COPY', 'فشل إنشاء الدليل "%s" أثناء نسخ الأصل');
