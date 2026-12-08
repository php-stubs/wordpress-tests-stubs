<?php
/**
 * Generated stub declarations for WordPress Tests.
 * @see https://wordpress.org
 * @see https://github.com/php-stubs/wordpress-tests-stubs
 */

/**
 * PHPUnit adapter layer.
 *
 * This class enhances the PHPUnit native `TestCase` with polyfills
 * for assertions and expectation methods added between PHPUnit 4.8 - 9.6.
 *
 * Additionally, the Polyfill TestCase offers a workaround for the addition
 * of the `void` return type to PHPUnit fixture methods by providing
 * overloadable snake_case versions of the typical fixture method names and
 * ensuring that PHPUnit handles those correctly.
 *
 * See {@link https://github.com/Yoast/PHPUnit-Polyfills} for full
 * documentation on the available polyfills and other features.
 */
abstract class PHPUnit_Adapter_TestCase extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{
}
/**
 * Defines a basic fixture to run multiple tests.
 *
 * Resets the state of the WordPress installation before and after every test.
 *
 * Includes utility functions and assertions useful for testing WordPress.
 *
 * All WordPress unit tests should inherit from this class.
 */
abstract class WP_UnitTestCase_Base extends \PHPUnit_Adapter_TestCase
{
    protected static $forced_tickets = array();
    protected $expected_deprecated = array();
    protected $caught_deprecated = array();
    protected $expected_doing_it_wrong = array();
    /** @var non-empty-string[] */
    protected $caught_doing_it_wrong = array();
    /**
     * URLs of blocked external HTTP requests made during the current test.
     *
     * @var list<non-falsy-string>
     */
    protected array $blocked_http_requests = array();
    protected static $hooks_saved = array();
    protected static $ignore_files;
    /**
     * The value of $GLOBALS['locale'] before each test, or null if it was unset.
     *
     * @var string|null
     */
    protected $original_locale;
    /**
     * The translation controller's locale before each test, or null if
     * set_up() did not capture it.
     *
     * @var string|null
     */
    protected $original_translation_locale;
    /**
     * Fixture factory.
     *
     * @deprecated 6.1.0 Use the WP_UnitTestCase_Base::factory() method instead.
     *
     * @var WP_UnitTest_Factory
     */
    protected $factory;
    /**
     * Fetches the factory object for generating WordPress fixtures.
     *
     * @return WP_UnitTest_Factory The fixture factory.
     */
    protected static function factory()
    {
    }
    /**
     * Retrieves the name of the class the static method is called in.
     *
     * @deprecated 5.3.0 Use the PHP native get_called_class() function instead.
     *
     * @return string The class name.
     */
    public static function get_called_class()
    {
    }
    /**
     * Runs the routine before setting up all tests.
     *
     * @global wpdb $wpdb WordPress database abstraction object.
     */
    public static function set_up_before_class()
    {
    }
    /**
     * Runs the routine after all tests have been run.
     */
    public static function tear_down_after_class()
    {
    }
    /**
     * Runs the routine before each test is executed.
     *
     * @global WP_Rewrite $wp_rewrite WordPress rewrite rules object.
     */
    public function set_up()
    {
    }
    /**
     * Returns the default-excluded groups that apply to a test and were not explicitly requested.
     *
     * @param string[] $groups Test groups.
     * @return string[] Matching excluded groups.
     */
    public static function get_default_excluded_groups_for_test(array $groups)
    {
    }
    /**
     * Sets the bcrypt cost option for password hashing during tests.
     *
     * @param array  $options   The options for password hashing.
     * @param string $algorithm The algorithm to use for hashing.
     */
    public function wp_hash_password_options(array $options, string $algorithm): array
    {
    }
    /**
     * After a test method runs, resets any state in WordPress the test method might have changed.
     *
     * @global wpdb       $wpdb         WordPress database abstraction object.
     * @global WP_Query   $wp_the_query Main WordPress query object.
     * @global WP_Query   $wp_query     WordPress query object.
     * @global WP         $wp           WordPress environment object.
     * @global WP_Rewrite $wp_rewrite   WordPress rewrite rules object.
     */
    public function tear_down()
    {
    }
    /**
     * Cleans the global scope (e.g `$_GET` and `$_POST`).
     */
    public function clean_up_global_scope()
    {
    }
    /**
     * Allows tests to be skipped on some automated runs.
     *
     * For test runs on GitHub Actions for something other than trunk,
     * we want to skip tests that only need to run for trunk.
     */
    public function skipOnAutomatedBranches()
    {
    }
    /**
     * Allows tests to be skipped when Multisite is not in use.
     *
     * Use in conjunction with the ms-required group.
     */
    public function skipWithoutMultisite()
    {
    }
    /**
     * Allows tests to be skipped when Multisite is in use.
     *
     * Use in conjunction with the ms-excluded group.
     */
    public function skipWithMultisite()
    {
    }
    /**
     * Allows tests to be skipped if the HTTP request times out.
     *
     * @param array|WP_Error $response HTTP response.
     */
    public function skipTestOnTimeout($response)
    {
    }
    /**
     * Reset the lazy load meta queue.
     */
    protected function reset_lazyload_queue()
    {
    }
    /**
     * Unregisters existing post types and register defaults.
     *
     * Run before each test in order to clean up the global scope, in case
     * a test forgets to unregister a post type on its own, or fails before
     * it has a chance to do so.
     */
    protected function reset_post_types()
    {
    }
    /**
     * Unregisters existing taxonomies and register defaults.
     *
     * Run before each test in order to clean up the global scope, in case
     * a test forgets to unregister a taxonomy on its own, or fails before
     * it has a chance to do so.
     */
    protected function reset_taxonomies()
    {
    }
    /**
     * Unregisters non-built-in post statuses.
     */
    protected function reset_post_statuses()
    {
    }
    /**
     * Resets `$_SERVER` variables
     */
    protected function reset__SERVER()
    {
    }
    /**
     * Saves the hook-related globals so they can be restored later.
     *
     * Stores $wp_filter, $wp_actions, $wp_filters, and $wp_current_filter
     * on a class variable so they can be restored on tear_down() using _restore_hooks().
     *
     * @global array $wp_filter         All of the filters and actions.
     * @global array $wp_actions        The number of times each action was triggered.
     * @global array $wp_filters        The number of times each filter was triggered.
     * @global array $wp_current_filter The list of current filters with the current one last.
     */
    protected function _backup_hooks()
    {
    }
    /**
     * Restores the hook-related globals to their state at set_up()
     * so that future tests aren't affected by hooks set during this last test.
     *
     * @global array $wp_filter         All of the filters and actions.
     * @global array $wp_actions        The number of times each action was triggered.
     * @global array $wp_filters        The number of times each filter was triggered.
     * @global array $wp_current_filter The list of current filters with the current one last.
     */
    protected function _restore_hooks()
    {
    }
    /**
     * Flushes the WordPress object cache.
     *
     * @global WP_Object_Cache $wp_object_cache WordPress Object Cache object.
     */
    public static function flush_cache()
    {
    }
    /**
     * Cleans up any registered meta keys.
     *
     * @since 5.1.0
     *
     * @global array $wp_meta_keys Global registry for meta keys.
     */
    public function unregister_all_meta_keys()
    {
    }
    /**
     * Starts a database transaction.
     *
     * @global wpdb $wpdb WordPress database abstraction object.
     */
    public function start_transaction()
    {
    }
    /**
     * Commits the queries in a transaction.
     *
     * @since 4.1.0
     *
     * @global wpdb $wpdb WordPress database abstraction object.
     */
    public static function commit_transaction()
    {
    }
    /**
     * Replaces the `CREATE TABLE` statement with a `CREATE TEMPORARY TABLE` statement.
     *
     * @param string $query The query to replace the statement for.
     * @return string The altered query.
     */
    public function _create_temporary_tables($query)
    {
    }
    /**
     * Replaces the `DROP TABLE` statement with a `DROP TEMPORARY TABLE` statement.
     *
     * @param string $query The query to replace the statement for.
     * @return string The altered query.
     */
    public function _drop_temporary_tables($query)
    {
    }
    /**
     * Retrieves the `wp_die()` handler.
     *
     * @param callable $handler The current die handler.
     * @return callable The test die handler.
     */
    public function get_wp_die_handler($handler)
    {
    }
    /**
     * Throws an exception when called.
     *
     * @since UT (3.7.0)
     * @since 5.9.0 Added the `$title` and `$args` parameters.
     *
     * @throws WPDieException Exception containing the message and the response code.
     *
     * @param string|WP_Error $message The `wp_die()` message or WP_Error object.
     * @param string          $title   The `wp_die()` title.
     * @param string|array    $args    The `wp_die()` arguments.
     */
    public function wp_die_handler($message, $title, $args)
    {
    }
    /**
     * Sets up the expectations for testing a deprecated call.
     *
     * @since 3.7.0
     */
    public function expectDeprecated()
    {
    }
    /**
     * Handles a deprecated expectation.
     *
     * The DocBlock should contain `@expectedDeprecated` to trigger this.
     *
     * @since 3.7.0
     * @since 6.1.0 Includes the actual unexpected `_doing_it_wrong()` message
     *              or deprecation notice in the output if one is encountered.
     */
    public function expectedDeprecated()
    {
    }
    /**
     * Blocks an external HTTP request that no other filter has answered.
     *
     * Added by set_up() for tests that are not in the `external-http` group, and
     * runs last on the filter so any mock set up by the test itself gets the
     * first say. Requests reaching this point are recorded and fail the test in
     * assert_post_conditions().
     *
     * @since 7.2.0
     *
     * @param false|array|WP_Error $response A preemptive response, or false when none was given.
     * @param array                $args     Request arguments.
     * @param string               $url      The request URL.
     * @return array|WP_Error The preemptive response, or an error for a blocked request.
     */
    public function block_external_http_request($response, array $args, string $url)
    {
    }
    /**
     * Detects post-test failure conditions.
     *
     * We use this method to detect expectedDeprecated and expectedIncorrectUsage annotations.
     *
     * @since 4.2.0
     */
    protected function assert_post_conditions()
    {
    }
    /**
     * Declares an expected `_deprecated_function()` or `_deprecated_argument()` call from within a test.
     *
     * @since 4.2.0
     *
     * @param string $deprecated Name of the function, method, class, or argument that is deprecated.
     *                           Must match the first parameter of the `_deprecated_function()`
     *                           or `_deprecated_argument()` call.
     */
    public function setExpectedDeprecated($deprecated)
    {
    }
    /**
     * Declares an expected `_doing_it_wrong()` call from within a test.
     *
     * @since 4.2.0
     *
     * @param string $doing_it_wrong Name of the function, method, or class that appears in
     *                               the first argument of the source `_doing_it_wrong()` call.
     */
    public function setExpectedIncorrectUsage($doing_it_wrong)
    {
    }
    /**
     * Redundant PHPUnit 6+ compatibility shim. DO NOT USE!
     *
     * This method is only left in place for backward compatibility reasons.
     *
     * @since 4.8.0
     * @deprecated 5.9.0 Use the PHPUnit native expectException*() methods directly.
     *
     * @param mixed      $exception
     * @param string     $message
     * @param int|string $code
     */
    public function setExpectedException($exception, $message = '', $code = \null)
    {
    }
    /**
     * Adds a deprecated function to the list of caught deprecated calls.
     *
     * @since 3.7.0
     * @since 6.1.0 Added the `$replacement`, `$version`, and `$message` parameters.
     *
     * @param string $function_name The deprecated function.
     * @param string $replacement   The function that should have been called.
     * @param string $version       The version of WordPress that deprecated the function.
     * @param string $message       Optional. A message regarding the change.
     */
    public function deprecated_function_run($function_name, $replacement, $version, $message = '')
    {
    }
    /**
     * Adds a function called in a wrong way to the list of `_doing_it_wrong()` calls.
     *
     * @since 3.7.0
     * @since 6.1.0 Added the `$message` and `$version` parameters.
     *
     * @param string $function_name The function to add.
     * @param string $message       A message explaining what has been done incorrectly.
     * @param string $version       The version of WordPress where the message was added.
     */
    public function doing_it_wrong_run($function_name, $message, $version)
    {
    }
    /**
     * Asserts that the given value is an instance of WP_Error.
     *
     * @param mixed  $actual  The value to check.
     * @param string $message Optional. Message to display when the assertion fails.
     *
     * @phpstan-assert WP_Error $actual
     */
    public function assertWPError($actual, $message = '')
    {
    }
    /**
     * Asserts that the given value is not an instance of WP_Error.
     *
     * @param mixed  $actual  The value to check.
     * @param string $message Optional. Message to display when the assertion fails.
     *
     * @phpstan-assert !WP_Error $actual
     */
    public function assertNotWPError($actual, $message = '')
    {
    }
    /**
     * Asserts that the given value is an instance of IXR_Error.
     *
     * @param mixed  $actual  The value to check.
     * @param string $message Optional. Message to display when the assertion fails.
     *
     * @phpstan-assert IXR_Error $actual
     */
    public function assertIXRError($actual, $message = '')
    {
    }
    /**
     * Asserts that the given value is not an instance of IXR_Error.
     *
     * @param mixed  $actual  The value to check.
     * @param string $message Optional. Message to display when the assertion fails.
     *
     * @phpstan-assert !IXR_Error $actual
     */
    public function assertNotIXRError($actual, $message = '')
    {
    }
    /**
     * Asserts that the given fields are present in the given object.
     *
     * @since UT (3.7.0)
     * @since 5.9.0 Added the `$message` parameter.
     *
     * @param object $actual  The object to check.
     * @param array  $fields  The fields to check.
     * @param string $message Optional. Message to display when the assertion fails.
     */
    public function assertEqualFields($actual, $fields, $message = '')
    {
    }
    /**
     * Asserts that two values are equal, with whitespace differences discarded.
     *
     * @since UT (3.7.0)
     * @since 5.9.0 Added the `$message` parameter.
     *
     * @param mixed  $expected The expected value.
     * @param mixed  $actual   The actual value.
     * @param string $message  Optional. Message to display when the assertion fails.
     */
    public function assertDiscardWhitespace($expected, $actual, $message = '')
    {
    }
    /**
     * Asserts that two values have the same type and value, with EOL differences discarded.
     *
     * @since 5.6.0
     * @since 5.8.0 Added support for nested arrays.
     * @since 5.9.0 Added the `$message` parameter.
     *
     * @param mixed  $expected The expected value.
     * @param mixed  $actual   The actual value.
     * @param string $message  Optional. Message to display when the assertion fails.
     */
    public function assertSameIgnoreEOL($expected, $actual, $message = '')
    {
    }
    /**
     * Asserts that two values are equal, with EOL differences discarded.
     *
     * @since 5.4.0
     * @since 5.6.0 Turned into an alias for `::assertSameIgnoreEOL()`.
     * @since 5.9.0 Added the `$message` parameter.
     *
     * @param mixed  $expected The expected value.
     * @param mixed  $actual   The actual value.
     * @param string $message  Optional. Message to display when the assertion fails.
     */
    public function assertEqualsIgnoreEOL($expected, $actual, $message = '')
    {
    }
    /**
     * Asserts that the contents of two un-keyed, single arrays are the same, without accounting for the order of elements.
     *
     * @since 5.6.0
     * @since 5.9.0 Added the `$message` parameter.
     *
     * @param array  $expected Expected array.
     * @param array  $actual   Array to check.
     * @param string $message  Optional. Message to display when the assertion fails.
     */
    public function assertSameSets($expected, $actual, $message = '')
    {
    }
    /**
     * Asserts that the contents of two un-keyed, single arrays are equal, without accounting for the order of elements.
     *
     * @since 3.5.0
     * @since 5.9.0 Added the `$message` parameter.
     *
     * @param array  $expected Expected array.
     * @param array  $actual   Array to check.
     * @param string $message  Optional. Message to display when the assertion fails.
     */
    public function assertEqualSets($expected, $actual, $message = '')
    {
    }
    /**
     * Asserts that the contents of two keyed, single arrays are the same, without accounting for the order of elements.
     *
     * @since 5.6.0
     * @since 5.9.0 Added the `$message` parameter.
     *
     * @param array  $expected Expected array.
     * @param array  $actual   Array to check.
     * @param string $message  Optional. Message to display when the assertion fails.
     */
    public function assertSameSetsWithIndex($expected, $actual, $message = '')
    {
    }
    /**
     * Asserts that the contents of two keyed, single arrays are equal, without accounting for the order of elements.
     *
     * @since 4.1.0
     * @since 5.9.0 Added the `$message` parameter.
     *
     * @param array  $expected Expected array.
     * @param array  $actual   Array to check.
     * @param string $message  Optional. Message to display when the assertion fails.
     */
    public function assertEqualSetsWithIndex($expected, $actual, $message = '')
    {
    }
    /**
     * Asserts that the given variable is a multidimensional array, and that all arrays are non-empty.
     *
     * @since 4.8.0
     * @since 5.9.0 Added the `$message` parameter.
     *
     * @param array  $actual  Array to check.
     * @param string $message Optional. Message to display when the assertion fails.
     */
    public function assertNonEmptyMultidimensionalArray($actual, $message = '')
    {
    }
    /**
     * Assert that two text strings representing file paths are the same, while ignoring
     * OS-specific differences in the directory separators.
     *
     * This allows for tests to be compatible for running on both *nix based as well as Windows OS.
     *
     * @since 6.7.0
     *
     * @param string $path_a File or directory path.
     * @param string $path_b File or directory path.
     */
    public function assertSamePathIgnoringDirectorySeparators($path_a, $path_b)
    {
    }
    /**
     * Normalize directory separators in a file path to be a forward slash.
     *
     * @since 6.7.0
     *
     * @param string $path File or directory path.
     * @return string The normalized file or directory path.
     */
    public function normalizeDirectorySeparatorsInPath($path)
    {
    }
    /**
     * Checks each of the WP_Query is_* functions/properties against expected boolean value.
     *
     * Any properties that are listed by name as parameters will be expected to be true; all others are
     * expected to be false. For example, assertQueryTrue( 'is_single', 'is_feed' ) means is_single()
     * and is_feed() must be true and everything else must be false to pass.
     *
     * @since 2.5.0
     * @since 3.8.0 Moved from `Tests_Query_Conditionals` to `WP_UnitTestCase`.
     * @since 5.3.0 Formalized the existing `...$prop` parameter by adding it
     *              to the function signature.
     *
     * @global WP_Query $wp_query WordPress Query object.
     *
     * @param string ...$prop Any number of WP_Query properties that are expected to be true for the current request.
     */
    public function assertQueryTrue(...$prop)
    {
    }
    /**
     * Check HTML markup (including blocks) for semantic equivalence.
     *
     * Given two markup strings, assert that they translate to the same semantic HTML tree,
     * normalizing tag names, attribute names, and attribute order. Furthermore, attributes
     * and class names are sorted and deduplicated, and whitespace in style attributes
     * is normalized. Finally, block delimiter comments are recognized and normalized,
     * applying the same principles.
     *
     * @since 6.9.0
     *
     * @param string      $expected         The expected HTML.
     * @param string      $actual           The actual HTML.
     * @param string|null $fragment_context Optional. The fragment context, for example "<td>" expected HTML
     *                                      must occur within "<table><tr>" fragment context. Default "<body>".
     *                                      Only "<body>" or `null` are supported at this time.
     *                                      Set to `null` to parse a full HTML document.
     * @param string|null $message          Optional. The assertion error message.
     */
    public function assertEqualHTML(string $expected, string $actual, ?string $fragment_context = '<body>', $message = 'HTML markup was not equivalent.'): void
    {
    }
    /**
     * Helper function to convert a single-level array containing text strings to a named data provider.
     *
     * The value of the data set will also be used as the name of the data set.
     *
     * Typical usage of this method:
     *
     *     public function data_provider_for_test_name() {
     *         $array = array(
     *             'value1',
     *             'value2',
     *         );
     *
     *         return $this->text_array_to_dataprovider( $array );
     *     }
     *
     * The returned result will look like:
     *
     *     array(
     *         'value1' => array( 'value1' ),
     *         'value2' => array( 'value2' ),
     *     )
     *
     * @since 6.1.0
     *
     * @param array $input Input array.
     * @return array Array which is usable as a test data provider with named data sets.
     */
    public static function text_array_to_dataprovider($input)
    {
    }
    /**
     * Sets the global state to as if a given URL has been requested.
     *
     * This sets:
     * - The super globals.
     * - The globals.
     * - The query variables.
     * - The main query.
     *
     * @since 3.5.0
     *
     * @param string $url The URL for the request.
     */
    public function go_to($url)
    {
    }
    /**
     * Skips the current test if there is an open Trac ticket associated with it.
     *
     * @since 3.5.0
     *
     * @param int $ticket_id Ticket number.
     */
    public function knownWPBug($ticket_id)
    {
    }
    /**
     * Skips the current test if there is an open Unit Test Trac ticket associated with it.
     *
     * @since 3.5.0
     * @deprecated No longer used since the Unit Test Trac was merged into the Core Trac.
     *
     * @param int $ticket_id Ticket number.
     */
    public function knownUTBug($ticket_id)
    {
    }
    /**
     * Skips the current test if there is an open Plugin Trac ticket associated with it.
     *
     * @since 3.5.0
     *
     * @param int $ticket_id Ticket number.
     */
    public function knownPluginBug($ticket_id)
    {
    }
    /**
     * Adds a Trac ticket number to the `$forced_tickets` property.
     *
     * @since 3.5.0
     *
     * @param int $ticket Ticket number.
     */
    public static function forceTicket($ticket)
    {
    }
    /**
     * Custom preparations for the PHPUnit process isolation template.
     *
     * When restoring global state between tests, PHPUnit defines all the constants that were already defined, and then
     * includes included files. This does not work with WordPress, as the included files define the constants.
     *
     * This method defines the constants after including files.
     *
     * @param Text_Template $template The template to prepare.
     */
    public function prepareTemplate(\Text_Template $template)
    {
    }
    /**
     * Creates a unique temporary file name.
     *
     * The directory in which the file is created depends on the environment configuration.
     *
     * @since 3.5.0
     *
     * @return string|bool Path on success, else false.
     */
    public function temp_filename()
    {
    }
    /**
     * Selectively deletes a file.
     *
     * Does not delete a file if its path is set in the `$ignore_files` property.
     *
     * @param string $file File path.
     */
    public function unlink($file)
    {
    }
    /**
     * Selectively deletes files from a directory.
     *
     * Does not delete files if their paths are set in the `$ignore_files` property.
     *
     * @since 4.0.0
     *
     * @param string $path Directory path.
     */
    public function rmdir($path)
    {
    }
    /**
     * Deletes files added to the `uploads` directory during tests.
     *
     * This method works in tandem with the `set_up()` and `rmdir()` methods:
     * - `set_up()` stores the initial `uploads` directory snapshot in the
     *   `$ignore_files` property, including when the directory is empty.
     * - `rmdir()` and its helper methods only delete files that are not listed
     *   in the `$ignore_files` property. If called during `tear_down()` in tests,
     *   this deletes files added after the initial snapshot.
     */
    public function remove_added_uploads()
    {
    }
    /**
     * Returns a list of all files contained inside a directory.
     *
     * @since 4.0.0
     *
     * @param string $dir Path to the directory to scan.
     * @return string[] List of file paths.
     */
    public function files_in_dir($dir)
    {
    }
    /**
     * Returns a list of all files contained inside the `uploads` directory.
     *
     * @since 4.0.0
     *
     * @return string[] List of file paths.
     */
    public function scan_user_uploads()
    {
    }
    /**
     * Deletes all directories contained inside a directory.
     *
     * @since 4.1.0
     *
     * @param string $path Path to the directory to scan.
     */
    public function delete_folders($path)
    {
    }
    /**
     * Retrieves all directories contained inside a directory.
     * Hidden directories are ignored.
     *
     * This is a helper for the `delete_folders()` method.
     *
     * @since 4.1.0
     * @since 6.1.0 No longer sets a (dynamic) property to keep track of the directories,
     *              but returns an array of the directories instead.
     *
     * @param string $dir Path to the directory to scan.
     * @return string[] List of directories.
     */
    public function scandir($dir)
    {
    }
    /**
     * Converts a microtime string into a float.
     *
     * @since 4.1.0
     *
     * @param string $microtime Time string generated by `microtime()`.
     * @return float `microtime()` output as a float.
     */
    protected function _microtime_to_float($microtime)
    {
    }
    /**
     * Deletes a user from the database in a Multisite-agnostic way.
     *
     * @since 4.3.0
     *
     * @param int $user_id User ID.
     * @return bool True if the user was deleted.
     */
    public static function delete_user($user_id)
    {
    }
    /**
     * Resets permalinks and flushes rewrites.
     *
     * @since 4.4.0
     *
     * @global WP_Rewrite $wp_rewrite WordPress rewrite rules object.
     *
     * @param string $structure Optional. Permalink structure to set. Default empty.
     */
    public function set_permalink_structure($structure = '')
    {
    }
    /**
     * Creates an attachment post from an uploaded file.
     *
     * @since 4.4.0
     * @since 6.2.0 Returns a WP_Error object on failure.
     *
     * @param array $upload         Array of information about the uploaded file, provided by wp_upload_bits().
     * @param int   $parent_post_id Optional. Parent post ID.
     * @return int|WP_Error The attachment ID on success, WP_Error object on failure.
     */
    public function _make_attachment($upload, $parent_post_id = 0)
    {
    }
    /**
     * Updates the modified and modified GMT date of a post in the database.
     *
     * @since 4.8.0
     *
     * @global wpdb $wpdb WordPress database abstraction object.
     *
     * @param int    $post_id Post ID.
     * @param string $date    Post date, in the format YYYY-MM-DD HH:MM:SS.
     * @return int|false 1 on success, or false on error.
     */
    protected function update_post_modified($post_id, $date)
    {
    }
    /**
     * Touches the given file and its directory if it doesn't already exist.
     *
     * This can be used to ensure a file that is implicitly relied on in a test exists
     * without it having to be built.
     *
     * @param string $file The file name.
     */
    public static function touch($file)
    {
    }
    /**
     * Wrapper for `wp_safe_remote_request()` that retries on error and skips the test on timeout.
     *
     * @param string $url  URL to retrieve.
     * @param array  $args Optional. Request arguments. Default empty array.
     * @return array|WP_Error The response or WP_Error on failure.
     */
    protected function wp_safe_remote_request($url, $args = array())
    {
    }
    /**
     * Wrapper for `wp_safe_remote_get()` that retries on error and skips the test on timeout.
     *
     * @param string $url  URL to retrieve.
     * @param array  $args Optional. Request arguments. Default empty array.
     * @return array|WP_Error The response or WP_Error on failure.
     */
    protected function wp_safe_remote_get($url, $args = array())
    {
    }
    /**
     * Wrapper for `wp_safe_remote_post()` that retries on error and skips the test on timeout.
     *
     * @param string $url  URL to retrieve.
     * @param array  $args Optional. Request arguments. Default empty array.
     * @return array|WP_Error The response or WP_Error on failure.
     */
    protected function wp_safe_remote_post($url, $args = array())
    {
    }
    /**
     * Wrapper for `wp_safe_remote_head()` that retries on error and skips the test on timeout.
     *
     * @param string $url  URL to retrieve.
     * @param array  $args Optional. Request arguments. Default empty array.
     * @return array|WP_Error The response or WP_Error on failure.
     */
    protected function wp_safe_remote_head($url, $args = array())
    {
    }
    /**
     * Wrapper for `wp_remote_request()` that retries on error and skips the test on timeout.
     *
     * @param string $url  URL to retrieve.
     * @param array  $args Optional. Request arguments. Default empty array.
     * @return array|WP_Error The response or WP_Error on failure.
     */
    protected function wp_remote_request($url, $args = array())
    {
    }
    /**
     * Wrapper for `wp_remote_get()` that retries on error and skips the test on timeout.
     *
     * @param string $url  URL to retrieve.
     * @param array  $args Optional. Request arguments. Default empty array.
     * @return array|WP_Error The response or WP_Error on failure.
     */
    protected function wp_remote_get($url, $args = array())
    {
    }
    /**
     * Wrapper for `wp_remote_post()` that retries on error and skips the test on timeout.
     *
     * @param string $url  URL to retrieve.
     * @param array  $args Optional. Request arguments. Default empty array.
     * @return array|WP_Error The response or WP_Error on failure.
     */
    protected function wp_remote_post($url, $args = array())
    {
    }
    /**
     * Wrapper for `wp_remote_head()` that retries on error and skips the test on timeout.
     *
     * @param string $url  URL to retrieve.
     * @param array  $args Optional. Request arguments. Default empty array.
     * @return array|WP_Error The response or WP_Error on failure.
     */
    protected function wp_remote_head($url, $args = array())
    {
    }
}
/**
 * A class to handle additional command line arguments passed to the script.
 *
 * If it is determined that phpunit was called with a --group that corresponds
 * to an @ticket annotation (such as `phpunit --group 12345` for bugs marked
 * as #WP12345), then it is assumed that known bugs should not be skipped.
 *
 * If WP_TESTS_FORCE_KNOWN_BUGS is already set in wp-tests-config.php, then
 * how you call phpunit has no effect.
 */
class WP_PHPUnit_Util_Getopt
{
    /**
     * Groups that are skipped by default for the current test run.
     *
     * @var array<string, bool>
     */
    protected static $skipped_groups = array();
    /**
     * Groups that were explicitly requested via the command line.
     *
     * @var array<string, bool>
     */
    protected static $requested_groups = array();
    /**
     * Initializes the default skipped groups for the current test mode.
     *
     * @return array<string, bool> The groups skipped by default.
     */
    protected static function get_default_skipped_groups()
    {
    }
    /**
     * Initializes the parsed command line state.
     */
    protected static function reset()
    {
    }
    public function __construct($argv)
    {
    }
    /**
     * Returns the groups that are still skipped by default for this run.
     *
     * @return string[]
     */
    public static function get_skipped_groups()
    {
    }
    /**
     * Determines whether a group was explicitly requested via the command line.
     *
     * @param string $group Group name.
     * @return bool Whether the group was explicitly requested.
     */
    public static function is_group_requested($group)
    {
    }
}
/**
 * Removes default-excluded tests from PHPUnit suites before class fixtures run.
 */
trait WP_PHPUnit_Default_Group_Filter_Methods
{
    /**
     * Filters default-excluded tests from a suite and all nested suites.
     *
     * @param PHPUnit\Framework\TestSuite $suite Test suite.
     */
    public function start_test_suite($suite)
    {
    }
    /**
     * Filters a test suite recursively.
     *
     * @param PHPUnit\Framework\TestSuite $suite Test suite.
     */
    protected function filter_suite($suite)
    {
    }
}
class WP_PHPUnit_Default_Group_Filter implements \PHPUnit_Framework_TestListener
{
    use \Yoast\PHPUnitPolyfills\TestListeners\TestListenerDefaultImplementation, \WP_PHPUnit_Default_Group_Filter_Methods {
        \WP_PHPUnit_Default_Group_Filter_Methods::start_test_suite insteadof \Yoast\PHPUnitPolyfills\TestListeners\TestListenerDefaultImplementation;
    }
}
/**
 * Unit Tests: Basic_Object cloass
 *
 * @package WordPress
 * @subpackage UnitTests
 * @since 4.7.0
 */
/**
 * Class used to test accessing methods and properties
 *
 * @since 4.0.0
 */
class Basic_Object
{
    public function __get($name)
    {
    }
    public function __set($name, $value)
    {
    }
    public function __isset($name)
    {
    }
    public function __unset($name)
    {
    }
    public function __call($name, $arguments)
    {
    }
}
/**
 * Class used to test accessing methods and properties.
 *
 * @since 4.0.0
 */
class Basic_Subclass extends \Basic_Object
{
}
/**
 * Unit Tests: JsonSerializable_Object
 *
 * @package WordPress
 * @subpackage UnitTests
 * @since 5.3.0
 */
class JsonSerializable_Object implements \JsonSerializable
{
    public function __construct($data)
    {
    }
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
    }
}
/**
 * Test custom ability class that extends WP_Ability.
 *
 * This class overrides do_execute() and check_permissions() directly,
 * allowing registration without execute_callback or permission_callback.
 */
class Tests_Custom_Ability_Class extends \WP_Ability
{
    /**
     * Custom execute implementation that multiplies instead of adds.
     *
     * @param mixed $input The input data.
     * @return int The result of multiplying a and b.
     */
    protected function do_execute($input = \null)
    {
    }
    /**
     * Custom permission check that always returns true.
     *
     * @param mixed $input The input data.
     * @return bool Always true.
     */
    public function check_permissions($input = \null)
    {
    }
}
/**
 * WP_Fake_Block_Type for testing
 *
 * @package WordPress
 * @subpackage Blocks
 * @since 5.0.0
 */
/**
 * Test class extending WP_Block_Type
 *
 * @since 5.0.0
 */
class WP_Fake_Block_Type extends \WP_Block_Type
{
    /**
     * Render the fake block.
     *
     * @param array  $attributes Optional. Block attributes. Default empty array.
     * @param string $content    Optional. Block content. Default empty string.
     * @return string Rendered block HTML.
     */
    public function render($attributes = array(), $content = '')
    {
    }
}
/**
 * WP_Fake_Hasher for testing
 *
 * @package WordPress
 * @since 6.8.0
 */
/**
 * Test class.
 *
 * @since 6.8.0
 */
class WP_Fake_Hasher
{
    public function __construct()
    {
    }
    /**
     * Hashes a password.
     *
     * @param string $password Password to hash.
     * @return string Hashed password.
     */
    public function HashPassword(string $password)
    {
    }
    /**
     * Checks the password hash.
     *
     * @param string $password Password to check.
     * @param string $hash     Hash to check against.
     * @return bool Whether the password hash is valid.
     */
    public function CheckPassword(string $password, string $hash)
    {
    }
}
/**
 * Fake Requests transport for HTTP unit tests.
 *
 * Returns canned raw HTTP responses so tests can exercise WP_Http request
 * handling (cookie normalization, redirect policy, response conversion)
 * without performing live network requests.
 *
 * Intentionally does not reimplement Requests transport behaviors such as
 * streaming to disk or response-size truncation. Those remain covered by the
 * real-transport integration tests in WP_HTTP_UnitTestCase.
 *
 * @package WordPress
 * @subpackage UnitTests
 * @since 7.2.0
 */
/**
 * Test-only Requests transport.
 */
class WP_Http_Unit_Test_Transport implements \WpOrg\Requests\Transport
{
    /**
     * Performs a request against the canned responses.
     *
     * @param string       $url     URL to request.
     * @param array        $headers Associative array of request headers.
     * @param string|array $data    Request data.
     * @param array        $options Request options.
     * @return string Raw HTTP response.
     *
     * @throws WpOrg\Requests\Exception When no canned response exists for the URL.
     */
    public function request($url, $headers = array(), $data = array(), $options = array())
    {
    }
    /**
     * Performs multiple requests sequentially.
     *
     * @param array $requests Request data.
     * @param array $options  Global options.
     * @return array Array of responses.
     */
    public function request_multiple($requests, $options)
    {
    }
    /**
     * Self-test whether the transport can be used.
     *
     * @param array<string, bool> $capabilities Optional. Capabilities to test against.
     * @return bool Always true for the test transport.
     */
    public static function test($capabilities = array())
    {
    }
}
/**
 * Extracts aggregate timing metrics from a PHPUnit JUnit report.
 */
final class WP_PHPUnit_Timing_Metrics
{
    /**
     * Extracts timing metrics from a JUnit XML file.
     *
     * @param string        $file              Path to the JUnit XML file.
     * @param callable|null $testcase_callback Optional callback invoked for each timed testcase.
     * @return array<string, float|int> Timing metrics keyed for CodeVitals.
     * @throws RuntimeException If the file cannot be read or contains invalid XML.
     */
    public static function from_file($file, $testcase_callback = \null)
    {
    }
}
/**
 * Unit tests covering WP_REST_Controller functionality using a flexible schema.
 *
 * @package WordPress
 * @subpackage REST API
 * @since 5.4.0
 */
/**
 * WP_REST_Test_Configurable_Controller class.
 *
 * @group restapi
 *
 * @since 5.4.0
 */
class WP_REST_Test_Configurable_Controller extends \WP_REST_Controller
{
    /**
     * Test schema.
     *
     * @since 5.4.0
     *
     * @var array $test_schema
     */
    protected $test_schema;
    /**
     * Class constructor.
     *
     * @since 5.4.0
     *
     * @param array $test_schema Schema for use in testing.
     */
    public function __construct($test_schema)
    {
    }
    /**
     * Provides the test schema.
     *
     * @since 5.4.0
     *
     * @return array Test schema.
     */
    public function get_test_schema()
    {
    }
    /**
     * Get the item's schema, conforming to JSON Schema.
     *
     * @since 5.4.0
     *
     * @return array
     */
    public function get_item_schema()
    {
    }
}
/**
 * REST API: WP_REST_Test_Search_Handler class
 *
 * @package WordPress
 * @subpackage REST_API
 */
/**
 * Test class extending WP_REST_Search_Handler
 */
class WP_REST_Test_Search_Handler extends \WP_REST_Search_Handler
{
    protected $items = array();
    public function __construct($amount = 10)
    {
    }
    public function search_items(\WP_REST_Request $request)
    {
    }
    public function prepare_item($id, array $fields)
    {
    }
    public function prepare_item_links($id)
    {
    }
}
/**
 * Class WP_Sitemaps_Empty_Test_Provider.
 *
 * Provides test data for additional registered providers.
 */
class WP_Sitemaps_Empty_Test_Provider extends \WP_Sitemaps_Provider
{
    /**
     * WP_Sitemaps_Empty_Test_Provider constructor.
     *
     * @param string $object_type Optional. Object type name to use. Default 'test'.
     */
    public function __construct($object_type = 'test')
    {
    }
    /**
     * Gets a URL list for a sitemap.
     *
     * @param int    $page_num       Page of results.
     * @param string $object_subtype Optional. Object subtype name. Default empty.
     * @return array[] Array of URL information for a sitemap.
     */
    public function get_url_list($page_num, $object_subtype = '')
    {
    }
    /**
     * Query for determining the number of pages.
     *
     * @param string $object_subtype Optional. Object subtype. Default empty.
     * @return int Total number of pages.
     */
    public function get_max_num_pages($object_subtype = '')
    {
    }
}
/**
 * Class WP_Sitemaps_Large_Test_Provider.
 *
 * Provides test data for additional registered providers.
 */
class WP_Sitemaps_Large_Test_Provider extends \WP_Sitemaps_Provider
{
    /**
     * Number of entries in the sitemap the provider produces.
     *
     * @var int
     */
    public $num_entries = 1;
    /**
     * WP_Sitemaps_Large_Test_Provider constructor.
     *
     * @param int $num_entries Optional. Number of entries in the sitemap.
     */
    public function __construct($num_entries = 50001)
    {
    }
    /**
     * Gets a URL list for a sitemap.
     *
     * @param int    $page_num       Page of results.
     * @param string $object_subtype Optional. Object subtype name. Default empty.
     * @return array[] Array of URL information for a sitemap.
     */
    public function get_url_list($page_num, $object_subtype = '')
    {
    }
    /**
     * Lists sitemap pages exposed by this provider.
     *
     * The returned data is used to populate the sitemap entries of the index.
     *
     * @return array[] Array of sitemap entries.
     */
    public function get_sitemap_entries()
    {
    }
    /**
     * Query for determining the number of pages.
     *
     * @param string $object_subtype Optional. Object subtype. Default empty.
     * @return int Total number of pages.
     */
    public function get_max_num_pages($object_subtype = '')
    {
    }
}
/**
 * Class WP_Sitemaps_Test_Provider.
 *
 * Provides test data for additional registered providers.
 */
class WP_Sitemaps_Test_Provider extends \WP_Sitemaps_Provider
{
    /**
     * WP_Sitemaps_Posts constructor.
     *
     * @param string $object_type Optional. Object type name to use. Default 'test'.
     */
    public function __construct($object_type = 'test')
    {
    }
    /**
     * Return the public post types, which excludes nav_items and similar types.
     * Attachments are also excluded. This includes custom post types with public = true
     *
     * @return array<string, stdClass> Map of object subtype objects keyed by their name.
     */
    public function get_object_subtypes()
    {
    }
    /**
     * Gets a URL list for a sitemap.
     *
     * @param int    $page_num       Page of results.
     * @param string $object_subtype Optional. Object subtype name. Default empty.
     * @return array[] Array of URL information for a sitemap.
     */
    public function get_url_list($page_num, $object_subtype = '')
    {
    }
    /**
     * Query for determining the number of pages.
     *
     * @param string $object_subtype Optional. Object subtype. Default empty.
     * @return int Total number of pages.
     */
    public function get_max_num_pages($object_subtype = '')
    {
    }
}
/**
 * Class WP_Test_Stream.
 *
 * An in-memory streamWrapper implementation for testing streams.  Writes to a
 * stream URL like "protocol://bucket/foo" will be stored in the static
 * variable WP_Test_Stream::$data['bucket']['/foo'].
 *
 * Creating a directory at "protocol://bucket/foo" will store the string
 * 'DIRECTORY' to the static variable WP_Test_Stream::$data['bucket']['/foo/']
 * (note the trailing slash).
 *
 * This class can be used to test that code works with basic read/write streams.
 *
 * This class does not register itself as a stream handler: test fixtures
 * should make the appropriate call to stream_wrapper_register().
 */
class WP_Test_Stream
{
    const FILE_MODE = 0100666;
    const DIRECTORY_MODE = 040777;
    /**
     * In-memory storage for files and directories simulated by this wrapper.
     */
    public static $data = array();
    public $position;
    public $file;
    public $bucket;
    public $data_ref;
    /**
     * The current context.
     *
     * @link https://www.php.net/manual/en/class.streamwrapper.php
     *
     * @var resource|null
     */
    public $context;
    /**
     * Opens a URL.
     *
     * @see streamWrapper::stream_open
     */
    public function stream_open($path, $mode, $options, &$opened_path)
    {
    }
    /**
     * Reads from a stream.
     *
     * @see streamWrapper::stream_read
     */
    public function stream_read($count)
    {
    }
    /**
     * Writes to a stream.
     *
     * @see streamWrapper::stream_write
     */
    public function stream_write($data)
    {
    }
    /**
     * Flushes the output.
     *
     * Writes are stored directly in memory, so there is nothing to flush.
     *
     * This method must be implemented. As of PHP 8.6, `fclose()`, `file_put_contents()`,
     * and `copy()` return false when a stream wrapper does not implement it.
     *
     * @see streamWrapper::stream_flush
     *
     * @return bool Always true.
     */
    public function stream_flush()
    {
    }
    /**
     * Seeks to specific location in a stream.
     *
     * @see streamWrapper::stream_seek
     *
     * @param int $offset The stream offset to seek to.
     * @param int $whence Optional. Seek position.
     * @return bool Returns true when position is updated, else false.
     */
    public function stream_seek($offset, $whence = \SEEK_SET)
    {
    }
    /**
     * Retrieves the current position of a stream.
     *
     * @see streamWrapper::stream_tell
     */
    public function stream_tell()
    {
    }
    /**
     * Tests for end-of-file.
     *
     * @see streamWrapper::stream_eof
     */
    public function stream_eof()
    {
    }
    /**
     * Change stream metadata.
     *
     * @see streamWrapper::stream_metadata
     */
    public function stream_metadata($path, $option, $value)
    {
    }
    /**
     * Creates a directory.
     *
     * @see streamWrapper::mkdir
     *
     * @param string $path    Directory which should be created.
     * @param int    $mode    The value passed to mkdir().
     * @param int    $options A bitwise mask of values, such as STREAM_MKDIR_RECURSIVE.
     * @return bool True on success, false on failure.
     */
    public function mkdir($path, $mode, $options)
    {
    }
    /**
     * Retrieves information about a file.
     *
     * @see streamWrapper::stream_stat
     */
    public function stream_stat()
    {
    }
    /**
     * Retrieves information about a file.
     *
     * @see streamWrapper::url_stat
     */
    public function url_stat($path, $flags)
    {
    }
    /**
     * Deletes a file.
     *
     * @see streamWrapper::unlink
     */
    public function unlink($path)
    {
    }
}
class WP_Tests_Exception extends \PHPUnit_Framework_Exception
{
}
/**
 * General exception for wp_die().
 */
class WPDieException extends \Exception
{
}
/**
 * Exception for cases of wp_die(), for Ajax tests.
 *
 * This means there was an error (no output, and a call to wp_die).
 *
 * @package    WordPress
 * @subpackage Unit Tests
 * @since      3.4.0
 */
class WPAjaxDieStopException extends \WPDieException
{
}
/**
 * Exception for cases of wp_die(), for Ajax tests.
 *
 * This means the execution of the Ajax function should be halted, but the unit test
 * can continue. The function finished normally and there was no error (output happened,
 * but wp_die was called to end execution). This is used with WP_Ajax_Response::send().
 *
 * @package    WordPress
 * @subpackage Unit Tests
 * @since      3.4.0
 */
class WPAjaxDieContinueException extends \WPDieException
{
}
class WP_UnitTest_Factory_Callback_After_Create
{
    /**
     * @var callable
     */
    public $callback;
    /**
     * WP_UnitTest_Factory_Callback_After_Create constructor.
     *
     * @since UT (3.7.0)
     *
     * @param callable $callback A callback function.
     */
    public function __construct($callback)
    {
    }
    /**
     * Calls the set callback on a given object.
     *
     * @since UT (3.7.0)
     *
     * @param int $object_id ID of the object to apply the callback on.
     * @return mixed Updated object field.
     */
    public function call($object_id)
    {
    }
}
/**
 * Exception thrown when a factory method fails to create, update, or retrieve an object.
 *
 * Factory methods used to return a WP_Error object on failure. Because the vast
 * majority of callers expect an object ID or an object, returning a WP_Error only
 * moved the failure further down the test, where it surfaced as a confusing
 * assertion failure. Throwing an exception instead stops the test at the point
 * where the fixture could not be created.
 *
 * @since 7.2.0
 */
class WP_UnitTest_Factory_Exception extends \Exception
{
}
/**
 * An abstract class that serves as a basis for all WordPress object-type factory classes.
 */
abstract class WP_UnitTest_Factory_For_Thing
{
    /**
     * Defines what default values the properties of a created object have.
     *
     * @var array<string, mixed>
     */
    public $default_generation_definitions;
    /**
     * Global factory that can be used to create other objects on the system.
     *
     * Held for the benefit of factories that need to create related fixtures. No core
     * factory reads it, which is why every subclass defaults it to null: a factory
     * constructed that way is fully functional.
     *
     * @var object|null
     */
    public $factory;
    /**
     * Creates a new factory, which will create objects of a specific Thing.
     *
     * @since UT (3.7.0)
     *
     * @param object|null          $factory                        Global factory that can be used to create other objects on the system, or null when there is none.
     * @param array<string, mixed> $default_generation_definitions Defines what default values should the properties of the object have. The default values can be generators -- an object with the next() method. There are some default generators:
     *                                                              - {@link WP_UnitTest_Generator_Sequence}
     *                                                              - {@link WP_UnitTest_Generator_Locale_Name}
     *                                                              - {@link WP_UnitTest_Factory_Callback_After_Create}
     */
    public function __construct($factory, $default_generation_definitions = array())
    {
    }
    /**
     * Creates an object and returns its ID.
     *
     * An implementation may still report a failure by returning a WP_Error object, as factories
     * outside core written before 7.2.0 do, or may throw, as the core factories do. create()
     * turns a WP_Error, or any value that is not a positive integer, into an exception either way.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 May throw an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed> $args The arguments.
     * @return int|WP_Error The object ID on success, or a WP_Error object on failure.
     * @throws WP_UnitTest_Factory_Exception When the object could not be created, if the implementation throws.
     */
    abstract public function create_object($args);
    /**
     * Updates an existing object.
     *
     * As with create_object(), an implementation may report a failure by returning a WP_Error
     * object or by throwing, and create() turns either into an exception.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 May throw an exception instead of returning a WP_Error object on failure.
     *
     * @param int                  $object_id The object ID.
     * @param array<string, mixed> $fields    The values to update.
     * @return int|WP_Error The object ID on success, or a WP_Error object on failure.
     * @throws WP_UnitTest_Factory_Exception When the object could not be updated, if the implementation throws.
     */
    abstract public function update_object($object_id, $fields);
    /**
     * Creates an object and returns its ID.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed>      $args                   Optional. The arguments for the object to create. Default empty array.
     * @param array<string, mixed>|null $generation_definitions Optional. The default values for the object. Default null.
     *
     * @return positive-int The object ID.
     * @throws WP_UnitTest_Factory_Exception When the object could not be created.
     */
    public function create($args = array(), $generation_definitions = \null)
    {
    }
    /**
     * Creates and returns an object.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed>      $args                   Optional. The arguments for the object to create. Default empty array.
     * @param array<string, mixed>|null $generation_definitions Optional. The default values for the object. Default null.
     *
     * @return object The created object. Can be anything.
     * @throws WP_UnitTest_Factory_Exception When the object could not be created or retrieved.
     */
    public function create_and_get($args = array(), $generation_definitions = \null)
    {
    }
    /**
     * Retrieves an object by ID.
     *
     * An implementation may still report that the object could not be retrieved by returning a
     * WP_Error object, null or false, as factories outside core written before 7.2.0 do, or may
     * throw, as the core factories do. create_and_get() turns any of those into an exception.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 May throw an exception instead of returning a WP_Error object, null or false when the object cannot be retrieved.
     *
     * @param int $object_id The object ID.
     * @return object|WP_Error|null|false The object, or a WP_Error object, null or false on failure. Implementations narrow this to their own object type.
     * @throws WP_UnitTest_Factory_Exception When the object could not be retrieved, if the implementation throws.
     */
    abstract public function get_object_by_id($object_id);
    /**
     * Creates multiple objects.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of including a WP_Error object in the result.
     *
     * @param int                       $count                  Amount of objects to create.
     * @param array<string, mixed>      $args                   Optional. The arguments for the object to create. Default empty array.
     * @param array<string, mixed>|null $generation_definitions Optional. The default values for the object. Default null.
     *
     * @return positive-int[] An array of object IDs.
     * @throws WP_UnitTest_Factory_Exception When one of the objects could not be created.
     */
    public function create_many($count, $args = array(), $generation_definitions = \null)
    {
    }
    /**
     * Combines the given arguments with the generation_definitions (defaults) and applies
     * possibly set callbacks on it.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed>      $args                   Optional. The arguments to combine with defaults. Default empty array.
     * @param array<string, mixed>|null $generation_definitions Optional. The defaults. Default null.
     * @param array|null                $callbacks              Optional. Array with callbacks to apply on the fields. Default null.
     *
     * @return array<string, mixed> The combined array.
     * @throws WP_UnitTest_Factory_Exception When a default value is neither a scalar nor a generator object.
     */
    public function generate_args($args = array(), $generation_definitions = \null, &$callbacks = \null)
    {
    }
    /**
     * Applies the callbacks on the created object.
     *
     * @since UT (3.7.0)
     *
     * @param array<string, WP_UnitTest_Factory_Callback_After_Create> $callbacks Array with callback functions, keyed by field name.
     * @param int                                                      $object_id ID of the object to apply callbacks for.
     * @return array<string, mixed> The altered fields.
     */
    public function apply_callbacks($callbacks, $object_id)
    {
    }
    /**
     * Instantiates a callback object for the given function name.
     *
     * @since UT (3.7.0)
     *
     * @param callable $callback The callback function.
     * @return WP_UnitTest_Factory_Callback_After_Create
     */
    public function callback($callback)
    {
    }
    /**
     * Asserts that the result of a create or update operation is a valid object ID.
     *
     * A WP_Error or a falsy result means the object could not be created or updated,
     * which is a fixture failure the test cannot recover from, so an exception is thrown
     * rather than letting the invalid value pass to the caller.
     *
     * @since 7.2.0
     *
     * @param mixed  $object_id The value returned by create_object() or update_object().
     * @param string $message   The message to use when the value is not a valid ID.
     * @return void
     * @throws WP_UnitTest_Factory_Exception When the value is a WP_Error object or not a positive integer.
     * @phpstan-assert int<1, max> $object_id
     */
    protected function assert_valid_object_id($object_id, string $message): void
    {
    }
    /**
     * Asserts that the result of a retrieval operation is an object, of the expected class if one is given.
     *
     * The WP_Error case is checked first, and separately. The class check below would reject
     * a WP_Error too, but only with the generic message, discarding the reason the retrieval
     * failed at the point where it is most useful.
     *
     * @since 7.2.0
     *
     * @param mixed                $retrieved      The value returned by the retrieval function.
     * @param int                  $object_id      The ID the object was retrieved by.
     * @param string|null          $expected_class The class the object is expected to be an instance of, or null to accept any object.
     * @param array<string, mixed> $args           Optional. The arguments the object was created with, reported in the message. Default empty array.
     * @return void
     * @throws WP_UnitTest_Factory_Exception When the value is a WP_Error object, is not an object, or is not of the expected class.
     *
     * @template T of object
     * @phpstan-param class-string<T>|null $expected_class
     * @phpstan-assert T $retrieved
     */
    protected function assert_valid_object($retrieved, int $object_id, ?string $expected_class, $args = array()): void
    {
    }
    /**
     * Adds slashes to the given value.
     *
     * @since UT (3.7.0)
     *
     * @param array|object|string|mixed $value The value to add slashes to.
     * @return array|string The value with the possibly applied slashes.
     */
    public function addslashes_deep($value)
    {
    }
}
/**
 * Unit test factory for posts.
 *
 * Note: The below @method notation is defined solely for the benefit of IDEs,
 * as a way to indicate the expected return value from the given factory method.
 *
 * @method WP_Post create_and_get( $args = array(), $generation_definitions = null )
 */
class WP_UnitTest_Factory_For_Post extends \WP_UnitTest_Factory_For_Thing
{
    public function __construct($factory = \null)
    {
    }
    /**
     * Creates a post object.
     *
     * @since UT (3.7.0)
     * @since 6.2.0 Returns a WP_Error object on failure.
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed> $args Array with elements for the post.
     * @return positive-int The post ID.
     * @throws WP_UnitTest_Factory_Exception When the post could not be created.
     */
    public function create_object($args)
    {
    }
    /**
     * Updates an existing post object.
     *
     * @since UT (3.7.0)
     * @since 6.2.0 Returns a WP_Error object on failure.
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param int                  $post_id ID of the post to update.
     * @param array<string, mixed> $fields  Post data.
     * @return positive-int The post ID.
     * @throws WP_UnitTest_Factory_Exception When the post could not be updated.
     */
    public function update_object($post_id, $fields)
    {
    }
    /**
     * Retrieves a post by a given ID.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of returning null when the object cannot be retrieved.
     *
     * @param int $post_id ID of the post to retrieve.
     * @return WP_Post The post object.
     * @throws WP_UnitTest_Factory_Exception When the post could not be retrieved.
     */
    public function get_object_by_id($post_id)
    {
    }
}
/**
 * Unit test factory for attachments.
 */
class WP_UnitTest_Factory_For_Attachment extends \WP_UnitTest_Factory_For_Post
{
    /**
     * Create an attachment fixture.
     *
     * @since UT (3.7.0)
     * @since 6.2.0 Returns a WP_Error object on failure.
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array $args {
     *     Array of arguments. Accepts all arguments that can be passed to
     *     wp_insert_attachment(), in addition to the following:
     *     @type int    $post_parent ID of the post to which the attachment belongs.
     *     @type string $file        Path of the attached file.
     * }
     * @param int          $legacy_parent Deprecated.
     * @param array        $legacy_args   Deprecated.
     * @return positive-int The attachment ID.
     * @throws WP_UnitTest_Factory_Exception When the attachment could not be created.
     */
    public function create_object($args, $legacy_parent = 0, $legacy_args = array())
    {
    }
    /**
     * Saves a file as an attachment.
     *
     * @since 4.4.0
     * @since 6.2.0 Returns a WP_Error object on failure.
     *
     * @param string $file           Full path to the file to create an attachment object for.
     *                               The name of the file will be used as the attachment name.
     * @param int    $parent_post_id ID of the post to attach the file to.
     * @return int|WP_Error The attachment ID on success, WP_Error object on failure.
     */
    public function create_upload_object($file, $parent_post_id = 0)
    {
    }
}
/**
 * Unit test factory for sites on a multisite network.
 *
 * Note: The below @method notation is defined solely for the benefit of IDEs,
 * as a way to indicate the expected return value from the given factory method.
 *
 * @method WP_Site create_and_get( $args = array(), $generation_definitions = null )
 */
class WP_UnitTest_Factory_For_Blog extends \WP_UnitTest_Factory_For_Thing
{
    public function __construct($factory = \null)
    {
    }
    /**
     * Creates a site object.
     *
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed> $args Arguments for the site object.
     * @return positive-int The site ID.
     * @throws WP_UnitTest_Factory_Exception When the site could not be created.
     */
    public function create_object($args)
    {
    }
    /**
     * Updates a site object.
     *
     * Not implemented. This throws rather than doing nothing so that an after-create
     * callback, whose result create() feeds through here, cannot look as though it was
     * applied when nothing was written.
     *
     * @todo Implement via wp_update_site(), so that after-create callbacks work with this factory.
     *
     * @since 7.2.0 Throws an exception instead of silently doing nothing.
     *
     * @param int                  $blog_id ID of the site to update.
     * @param array<string, mixed> $fields  The fields to update.
     * @return never
     * @throws WP_UnitTest_Factory_Exception Always, since updating a site is not supported.
     */
    public function update_object($blog_id, $fields)
    {
    }
    /**
     * Retrieves a site by a given ID.
     *
     * @since 7.2.0 Throws an exception instead of returning null when the object cannot be retrieved.
     *
     * @param int $blog_id ID of the site to retrieve.
     * @return WP_Site The site object.
     * @throws WP_UnitTest_Factory_Exception When the site could not be retrieved.
     */
    public function get_object_by_id($blog_id)
    {
    }
}
/**
 * Factory for creating fixtures for the deprecated Links/Bookmarks API.
 *
 * @since 4.6.0
 */
class WP_UnitTest_Factory_For_Bookmark extends \WP_UnitTest_Factory_For_Thing
{
    public function __construct($factory = \null)
    {
    }
    /**
     * Creates a link object.
     *
     * @since 4.6.0
     * @since 6.2.0 Returns a WP_Error object on failure.
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed> $args Arguments for the link object.
     * @return positive-int The link ID.
     * @throws WP_UnitTest_Factory_Exception When the link could not be created.
     */
    public function create_object($args)
    {
    }
    /**
     * Updates a link object.
     *
     * @since 4.6.0
     * @since 6.2.0 Returns a WP_Error object on failure.
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param int                  $link_id ID of the link to update.
     * @param array<string, mixed> $fields  The fields to update.
     * @return positive-int The link ID.
     * @throws WP_UnitTest_Factory_Exception When the link could not be updated.
     */
    public function update_object($link_id, $fields)
    {
    }
    /**
     * Retrieves a link by a given ID.
     *
     * @since 4.6.0
     * @since 7.2.0 Throws an exception instead of returning null when the object cannot be retrieved.
     *
     * @param int $link_id ID of the link to retrieve.
     * @return stdClass The link object.
     * @throws WP_UnitTest_Factory_Exception When the link could not be retrieved.
     */
    public function get_object_by_id($link_id)
    {
    }
}
/**
 * Unit test factory for comments.
 *
 * Note: The below @method notation is defined solely for the benefit of IDEs,
 * as a way to indicate the expected return value from the given factory method.
 *
 * @method WP_Comment create_and_get( $args = array(), $generation_definitions = null )
 */
class WP_UnitTest_Factory_For_Comment extends \WP_UnitTest_Factory_For_Thing
{
    public function __construct($factory = \null)
    {
    }
    /**
     * Inserts a comment.
     *
     * @since UT (3.7.0)
     * @since 6.2.0 Returns a WP_Error object on failure.
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @global wpdb $wpdb WordPress database abstraction object.
     *
     * @param array<string, mixed> $args The comment details.
     * @return positive-int The comment ID.
     * @throws WP_UnitTest_Factory_Exception When the comment could not be created.
     */
    public function create_object($args)
    {
    }
    /**
     * Updates a comment.
     *
     * @since UT (3.7.0)
     * @since 6.2.0 Returns a WP_Error object on failure.
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param int                  $comment_id The comment ID.
     * @param array<string, mixed> $fields     The comment details.
     * @return positive-int The comment ID.
     * @throws WP_UnitTest_Factory_Exception When the comment could not be updated.
     */
    public function update_object($comment_id, $fields)
    {
    }
    /**
     * Creates multiple comments on a given post.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of including a WP_Error object in the result.
     *
     * @param int                       $post_id                ID of the post to create comments for.
     * @param int                       $count                  Total amount of comments to create.
     * @param array<string, mixed>      $args                   The comment details.
     * @param array<string, mixed>|null $generation_definitions Default values.
     * @return positive-int[] Array with the comment IDs.
     * @throws WP_UnitTest_Factory_Exception When one of the comments could not be created.
     */
    public function create_post_comments($post_id, $count = 1, $args = array(), $generation_definitions = \null)
    {
    }
    /**
     * Retrieves a comment by a given ID.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of returning null when the object cannot be retrieved.
     *
     * @param int $comment_id ID of the comment to retrieve.
     * @return WP_Comment The comment object.
     * @throws WP_UnitTest_Factory_Exception When the comment could not be retrieved.
     */
    public function get_object_by_id($comment_id)
    {
    }
}
/**
 * Unit test factory for networks.
 *
 * Note: The below @method notation is defined solely for the benefit of IDEs,
 * as a way to indicate the expected return value from the given factory method.
 *
 * @method WP_Network create_and_get( $args = array(), $generation_definitions = null )
 */
class WP_UnitTest_Factory_For_Network extends \WP_UnitTest_Factory_For_Thing
{
    public function __construct($factory = \null)
    {
    }
    /**
     * Creates a network object.
     *
     * @since 3.9.0
     * @since 6.2.0 Returns a WP_Error object on failure.
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed> $args Arguments for the network object.
     * @return positive-int The network ID.
     * @throws WP_UnitTest_Factory_Exception When the network could not be created.
     */
    public function create_object($args)
    {
    }
    /**
     * Updates a network object.
     *
     * Not implemented. This throws rather than doing nothing so that an after-create
     * callback, whose result create() feeds through here, cannot look as though it was
     * applied when nothing was written.
     *
     * @todo Implement via a direct update of the site table, so that after-create callbacks work with this factory.
     *
     * @since 3.9.0
     * @since 7.2.0 Throws an exception instead of silently doing nothing.
     *
     * @param int                  $network_id ID of the network to update.
     * @param array<string, mixed> $fields     The fields to update.
     * @return never
     * @throws WP_UnitTest_Factory_Exception Always, since updating a network is not supported.
     */
    public function update_object($network_id, $fields)
    {
    }
    /**
     * Retrieves a network by a given ID.
     *
     * @since 3.9.0
     * @since 7.2.0 Throws an exception instead of returning null when the object cannot be retrieved.
     *
     * @param int $network_id ID of the network to retrieve.
     * @return WP_Network The network object.
     * @throws WP_UnitTest_Factory_Exception When the network could not be retrieved.
     */
    public function get_object_by_id($network_id)
    {
    }
}
/**
 * Unit test factory for terms.
 */
class WP_UnitTest_Factory_For_Term extends \WP_UnitTest_Factory_For_Thing
{
    const DEFAULT_TAXONOMY = 'post_tag';
    /**
     * @param object|null           $factory  Optional. Global factory that can be used to create other objects on the system. Default null.
     * @param non-falsy-string|null $taxonomy Optional. The taxonomy to create terms in. Default self::DEFAULT_TAXONOMY.
     */
    public function __construct($factory = \null, ?string $taxonomy = \null)
    {
    }
    /**
     * Creates a term object.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed> $args Array of arguments for inserting a term.
     * @return positive-int The term ID.
     * @throws WP_UnitTest_Factory_Exception When the term could not be created.
     */
    public function create_object($args)
    {
    }
    /**
     * Updates the term.
     *
     * @since UT (3.7.0)
     * @since 6.2.0 Returns a WP_Error object on failure.
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param int|WP_Term          $term   The term to update.
     * @param array<string, mixed> $fields Array of arguments for updating a term.
     * @return positive-int The term ID.
     * @throws WP_UnitTest_Factory_Exception When the term could not be updated.
     */
    public function update_object($term, $fields)
    {
    }
    /**
     * Attach terms to the given post.
     *
     * @since UT (3.7.0)
     *
     * @param int          $post_id  The post ID.
     * @param string|array $terms    An array of terms to set for the post, or a string of terms
     *                               separated by commas. Hierarchical taxonomies must always pass IDs rather
     *                               than names so that children with the same names but different parents
     *                               aren't confused.
     * @param string       $taxonomy Taxonomy name.
     * @param bool         $append   Optional. If true, don't delete existing terms, just add on. If false,
     *                               replace the terms with the new terms. Default true.
     *
     * @return array|false|WP_Error Array of term taxonomy IDs of affected terms. WP_Error or false on failure.
     */
    public function add_post_terms($post_id, $terms, $taxonomy, $append = \true)
    {
    }
    /**
     * Create a term and returns it as an object.
     *
     * @since 4.3.0
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed>      $args                   Array of arguments for inserting a term.
     * @param array<string, mixed>|null $generation_definitions The default values.
     * @return WP_Term Term object.
     * @throws WP_UnitTest_Factory_Exception When the term could not be created or retrieved.
     */
    public function create_and_get($args = array(), $generation_definitions = \null)
    {
    }
    /**
     * Retrieves the term by a given ID.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object or null when the term cannot be retrieved.
     *
     * @param int $term_id ID of the term to retrieve.
     * @return WP_Term The term object.
     * @throws WP_UnitTest_Factory_Exception When the term could not be retrieved.
     */
    public function get_object_by_id($term_id)
    {
    }
}
/**
 * Unit test factory for users.
 *
 * Note: The below @method notation is defined solely for the benefit of IDEs,
 * as a way to indicate the expected return value from the given factory method.
 *
 * @method WP_User create_and_get( $args = array(), $generation_definitions = null )
 */
class WP_UnitTest_Factory_For_User extends \WP_UnitTest_Factory_For_Thing
{
    public function __construct($factory = \null)
    {
    }
    /**
     * Inserts an user.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param array<string, mixed> $args The user data to insert.
     * @return positive-int The user ID.
     * @throws WP_UnitTest_Factory_Exception When the user could not be created.
     */
    public function create_object($args)
    {
    }
    /**
     * Updates the user data.
     *
     * @since UT (3.7.0)
     * @since 7.2.0 Throws an exception instead of returning a WP_Error object on failure.
     *
     * @param int                  $user_id ID of the user to update.
     * @param array<string, mixed> $fields  The user data to update.
     * @return positive-int The user ID.
     * @throws WP_UnitTest_Factory_Exception When the user could not be updated.
     */
    public function update_object($user_id, $fields)
    {
    }
    /**
     * Retrieves the user for a given ID.
     *
     * @since UT (3.7.0)
     *
     * @param int $user_id ID of the user ID to retrieve.
     * @return WP_User The user object.
     */
    public function get_object_by_id($user_id)
    {
    }
}
/**
 * A factory for making WordPress data with a cross-object type API.
 *
 * Tests should use this factory to generate test fixtures.
 */
class WP_UnitTest_Factory
{
    /**
     * Generates post fixtures for use in tests.
     *
     * @var WP_UnitTest_Factory_For_Post
     */
    public $post;
    /**
     * Generates attachment fixtures for use in tests.
     *
     * @var WP_UnitTest_Factory_For_Attachment
     */
    public $attachment;
    /**
     * Generates comment fixtures for use in tests.
     *
     * @var WP_UnitTest_Factory_For_Comment
     */
    public $comment;
    /**
     * Generates user fixtures for use in tests.
     *
     * @var WP_UnitTest_Factory_For_User
     */
    public $user;
    /**
     * Generates taxonomy term fixtures for use in tests.
     *
     * @var WP_UnitTest_Factory_For_Term
     */
    public $term;
    /**
     * Generates category fixtures for use in tests.
     *
     * @var WP_UnitTest_Factory_For_Term
     */
    public $category;
    /**
     * Generates tag fixtures for use in tests.
     *
     * @var WP_UnitTest_Factory_For_Term
     */
    public $tag;
    /**
     * Generates bookmark (link) fixtures for use in tests.
     *
     * @since 4.6.0
     * @var WP_UnitTest_Factory_For_Bookmark
     */
    public $bookmark;
    /**
     * Generates blog (site) fixtures for use in Multisite tests.
     *
     * @var WP_UnitTest_Factory_For_Blog
     */
    public $blog;
    /**
     * Generates network fixtures for use in Multisite tests.
     *
     * @var WP_UnitTest_Factory_For_Network
     */
    public $network;
    public function __construct()
    {
    }
}
class WP_UnitTest_Generator_Sequence
{
    public static $incr = -1;
    public $next;
    public $template_string;
    public function __construct($template_string = '%s')
    {
    }
    public function next()
    {
    }
    /**
     * Get the incrementor.
     *
     * @since 4.6.0
     *
     * @return int
     */
    public function get_incr()
    {
    }
    /**
     * Get the template string.
     *
     * @since 4.6.0
     *
     * @return string
     */
    public function get_template_string()
    {
    }
}
class WP_Filesystem_MockFS extends \WP_Filesystem_Base
{
    public $verbose = \false;
    // Enable to debug WP_Filesystem_Base::find_folder() / etc.
    public $errors = array();
    public $method = 'MockFS';
    public function __construct()
    {
    }
    public function connect()
    {
    }
    // Copy of core's function, but accepts a path.
    public function abspath($path = \false)
    {
    }
    // Mock FS-specific functions:
    /**
     * Sets initial filesystem environment and/or clears the current environment.
     * Can also be passed the initial filesystem to be setup which is passed to self::setfs()
     */
    public function init($paths = '', $home_dir = '/')
    {
    }
    /**
     * "Bulk Loads" a filesystem into the internal virtual filesystem
     */
    public function setfs($paths)
    {
    }
    // Here starteth the WP_Filesystem functions.
    public function mkdir(
        $path,
        /* Optional args are ignored */
        $chmod = \false,
        $chown = \false,
        $chgrp = \false
    )
    {
    }
    public function put_contents($path, $contents = '', $mode = \null)
    {
    }
    public function get_contents($file)
    {
    }
    public function cwd()
    {
    }
    public function chdir($path)
    {
    }
    public function exists($path)
    {
    }
    public function is_file($file)
    {
    }
    public function is_dir($path)
    {
    }
    public function dirlist($path = '.', $include_hidden = \true, $recursive = \false)
    {
    }
}
class MockFS_Node
{
    public $name;
    // The "name" of the entry, does not include a slash (exception, root).
    public $type;
    // The type of the entry 'f' for file, 'd' for directory.
    public $path;
    // The full path to the entry.
    public function __construct($path)
    {
    }
    public function is_file()
    {
    }
    public function is_dir()
    {
    }
}
class MockFS_Directory_Node extends \MockFS_Node
{
    public $type = 'd';
    public $children = array();
    // The child nodes of this directory.
}
class MockFS_File_Node extends \MockFS_Node
{
    public $type = 'f';
    public $contents = '';
    // The contents of the file.
    public function __construct($path, $contents = '')
    {
    }
}
class WP_Image_Editor_Mock extends \WP_Image_Editor
{
    public static $load_return = \true;
    public static $test_return = \true;
    public static $save_return = array();
    public static $spy = array();
    public static $edit_return = array();
    public static $size_return = \null;
    // Allow testing of jpeg_quality filter.
    public function set_mime_type($mime_type = \null)
    {
    }
    public function load()
    {
    }
    public static function test($args = array())
    {
    }
    public static function supports_mime_type($mime_type)
    {
    }
    public function resize($max_w, $max_h, $crop = \false)
    {
    }
    public function multi_resize($sizes)
    {
    }
    public function crop($src_x, $src_y, $src_w, $src_h, $dst_w = \null, $dst_h = \null, $src_abs = \false)
    {
    }
    public function rotate($angle)
    {
    }
    public function flip($horz, $vert)
    {
    }
    public function save($destfilename = \null, $mime_type = \null)
    {
    }
    public function stream($mime_type = \null)
    {
    }
    public function get_size()
    {
    }
}
/**
 * File for Mock_Invokable class.
 *
 * @package WordPress
 * @subpackage UnitTests
 */
/**
 * Class Mock_Invokable.
 *
 * This class is used to mock a class that has an `__invoke` method.
 */
class Mock_Invokable
{
    public function __invoke()
    {
    }
}
/**
 * Test class extending WP_PHPMailer.
 *
 * @since 4.5.0
 */
class MockPHPMailer extends \WP_PHPMailer
{
    public $mock_sent = array();
    public function preSend()
    {
    }
    /**
     * Override postSend() so mail isn't actually sent.
     */
    public function postSend()
    {
    }
    /**
     * Decorator to return the information for a sent mock.
     *
     * @since 4.5.0
     *
     * @param int $index Optional. Array index of mock_sent value.
     * @return object
     */
    public function get_sent($index = 0)
    {
    }
    /**
     * Get a recipient for a sent mock.
     *
     * @since 4.5.0
     *
     * @param string $address_type    The type of address for the email such as to, cc or bcc.
     * @param int    $mock_sent_index Optional. The sent_mock index we want to get the recipient for.
     * @param int    $recipient_index Optional. The recipient index in the array.
     * @return bool|object Returns object on success, or false if any of the indices don't exist.
     */
    public function get_recipient($address_type, $mock_sent_index = 0, $recipient_index = 0)
    {
    }
}
class Spy_REST_Server extends \WP_REST_Server
{
    /** @var array<string, string> */
    public $sent_headers = array();
    public $sent_body = '';
    public $last_request = \null;
    public $override_by_default = \false;
    public $status = \null;
    /**
     * Gets the raw $endpoints data from the server.
     *
     * @return array
     */
    public function get_raw_endpoint_data()
    {
    }
    /**
     * Allow calling protected methods from tests.
     *
     * @param string $method Method to call.
     * @param array  $args   Arguments to pass to the method.
     * @return mixed
     */
    public function __call($method, $args)
    {
    }
    /**
     * Adds a header to the list of sent headers.
     *
     * @param string $header Header name.
     * @param string $value  Header value.
     */
    public function send_header($header, $value)
    {
    }
    /**
     * Removes a header from the list of sent headers.
     *
     * @param string $header Header name.
     */
    public function remove_header($header)
    {
    }
    /**
     * Stores last set status.
     *
     * @param int $status HTTP status.
     */
    public function set_status($status)
    {
    }
    /**
     * Overrides the dispatch method so we can get a handle on the request object.
     *
     * @param  WP_REST_Request $request Request to attempt dispatching.
     * @return WP_REST_Response Response returned by the callback.
     */
    public function dispatch($request)
    {
    }
    /**
     * Overrides the register_route method so we can re-register routes internally if needed.
     *
     * @param string $route_namespace Namespace.
     * @param string $route           The REST route.
     * @param array  $route_args      Route arguments.
     * @param bool   $override        Optional. Whether the route should be overridden if it already exists.
     *                                Default false. Also set `$GLOBALS['wp_rest_server']->override_by_default = true`
     *                                to set overrides when you don't have access to the caller context.
     */
    public function register_route($route_namespace, $route, $route_args, $override = \false)
    {
    }
    /**
     * Serves the request and returns the result.
     *
     * @param string $path Optional. The request route. If not set, `$_SERVER['PATH_INFO']` will be used.
     *                     Default null.
     * @return null|false Null if not served and a HEAD request, false otherwise.
     */
    public function serve_request($path = \null)
    {
    }
}
/**
 * Basic abstract test class.
 *
 * All WordPress unit tests should inherit from this class.
 */
abstract class WP_UnitTestCase extends \WP_UnitTestCase_Base
{
}
/**
 * Ajax test case class
 *
 * @package    WordPress
 * @subpackage UnitTests
 * @since      3.4.0
 */
abstract class WP_Ajax_UnitTestCase extends \WP_UnitTestCase
{
    /**
     * Last Ajax response. This is set via echo -or- wp_die.
     *
     * @var string
     */
    protected $_last_response = '';
    /**
     * List of Ajax actions called via GET.
     *
     * @var array
     */
    protected static $_core_actions_get = array('fetch-list', 'ajax-tag-search', 'imgedit-preview', 'oembed-cache', 'autocomplete-user', 'dashboard-widgets', 'logged-in');
    /**
     * Saved error reporting level.
     *
     * @var int
     */
    protected $_error_level = 0;
    /**
     * List of Ajax actions called via POST.
     *
     * @var array
     */
    protected static $_core_actions_post = array('oembed_cache', 'image-editor', 'delete-comment', 'delete-tag', 'delete-link', 'delete-meta', 'delete-post', 'trash-post', 'untrash-post', 'delete-page', 'dim-comment', 'add-link-category', 'add-tag', 'get-tagcloud', 'get-comments', 'replyto-comment', 'edit-comment', 'add-menu-item', 'add-meta', 'add-user', 'closed-postboxes', 'hidden-columns', 'meta-box-reordering', 'update-welcome-panel', 'menu-get-metabox', 'wp-link-ajax', 'menu-locations-save', 'menu-quick-search', 'meta-box-order', 'get-permalink', 'sample-permalink', 'inline-save', 'inline-save-tax', 'find_posts', 'widgets-order', 'save-widget', 'set-post-thumbnail', 'date_format', 'time_format', 'wp-fullscreen-save-post', 'wp-remove-post-lock', 'dismiss-wp-pointer', 'send-attachment-to-editor', 'heartbeat', 'nopriv_heartbeat', 'get-revision-diffs', 'save-user-color-scheme', 'update-widget', 'query-themes', 'parse-embed', 'set-attachment-thumbnail', 'parse-media-shortcode', 'destroy-sessions', 'install-plugin', 'update-plugin', 'press-this-save-post', 'press-this-add-category', 'crop-image', 'generate-password', 'save-wporg-username', 'delete-plugin', 'search-plugins', 'search-install-plugins', 'activate-plugin', 'update-theme', 'delete-theme', 'install-theme', 'get-post-thumbnail-html', 'wp-privacy-export-personal-data', 'wp-privacy-erase-personal-data');
    public static function set_up_before_class()
    {
    }
    /**
     * Registers the core Ajax actions.
     */
    protected static function register_core_actions()
    {
    }
    /**
     * Sets up the test fixture.
     *
     * Overrides wp_die(), pretends to be Ajax, and suppresses warnings.
     */
    public function set_up()
    {
    }
    /**
     * Tears down the test fixture.
     *
     * Resets $_POST, removes the wp_die() override, restores error reporting.
     */
    public function tear_down()
    {
    }
    /**
     * Clears login cookies, unsets the current user.
     */
    public function logout()
    {
    }
    /**
     * Returns our callback handler
     *
     * @return callable
     */
    public function getDieHandler()
    {
    }
    /**
     * Handler for wp_die().
     *
     * Save the output for analysis, stop execution by throwing an exception.
     *
     * Error conditions (no output, just die) will throw <code>WPAjaxDieStopException( $message )</code>.
     * You can test for this with:
     * <code>
     * $this->expectException( 'WPAjaxDieStopException' );
     * $this->expectExceptionMessage( 'something contained in $message' );
     * </code>
     *
     * Normal program termination (wp_die called at the end of output) will throw <code>WPAjaxDieContinueException( $message )</code>.
     * You can test for this with:
     * <code>
     * $this->expectException( 'WPAjaxDieContinueException' );
     * $this->expectExceptionMessage( 'something contained in $message' );
     * </code>
     *
     * @param string $message The message to set.
     *
     * @throws WPAjaxDieStopException     Thrown to stop further execution.
     * @throws WPAjaxDieContinueException Thrown to stop execution of the Ajax function,
     *                                    but continue the unit test.
     */
    public function dieHandler($message)
    {
    }
    /**
     * Switches between user roles.
     *
     * E.g. administrator, editor, author, contributor, subscriber.
     *
     * @param string $role The role to set.
     */
    protected function _setRole($role)
    {
    }
    /**
     * Mimics the Ajax handling of admin-ajax.php.
     *
     * Captures the output via output buffering, and if there is any,
     * stores it in $this->_last_response.
     *
     * @param string $action The action to handle.
     */
    protected function _handleAjax($action)
    {
    }
    /**
     * Dispatches an Ajax action and returns its response.
     *
     * Fails the test if the handler returns without calling wp_die().
     *
     * @since 7.2.0
     *
     * @param string $action The action to handle.
     * @return string The output if any was sent, otherwise the wp_die() message.
     */
    protected function get_ajax_response($action)
    {
    }
}
abstract class WP_Canonical_UnitTestCase extends \WP_UnitTestCase
{
    public static $old_current_user;
    public static $author_id;
    public static $post_ids = array();
    public static $comment_ids = array();
    public static $term_ids = array();
    public static $terms = array();
    public static $old_options = array();
    /**
     * This can be defined in a subclass of this class which contains its own data() method.
     * Those tests will be run against the specified permastruct.
     */
    public $structure = '/%year%/%monthnum%/%day%/%postname%/';
    public static function wpSetUpBeforeClass(\WP_UnitTest_Factory $factory)
    {
    }
    public static function wpTearDownAfterClass()
    {
    }
    public function set_up()
    {
    }
    /**
     * Generate fixtures to be shared between canonical tests.
     *
     * Abstracted here because it's invoked by wpSetUpBeforeClass() in more than one class.
     *
     * @since 4.1.0
     */
    public static function generate_shared_fixtures(\WP_UnitTest_Factory $factory)
    {
    }
    /**
     * Clean up shared fixtures.
     *
     * @since 4.1.0
     */
    public static function delete_shared_fixtures()
    {
    }
    /**
     * Assert that a given URL is the same a the canonical URL generated by WP.
     *
     * @since 4.1.0
     *
     * @param string $test_url                Raw URL that will be run through redirect_canonical().
     * @param string $expected                Expected string.
     * @param int    $ticket                  Optional. Trac ticket number.
     * @param array  $expected_doing_it_wrong Array of class/function names expected to throw _doing_it_wrong() notices.
     */
    public function assertCanonical($test_url, $expected, $ticket = 0, $expected_doing_it_wrong = array())
    {
    }
    /**
     * Get the canonical URL given a raw URL.
     *
     * @param string $test_url Should be relative to the site "front", ie /category/uncategorized/
     *                         as opposed to http://example.com/category/uncategorized/
     * @return string Returns the original $test_url if no canonical can be generated, otherwise returns
     *                the fully-qualified URL as generated by redirect_canonical().
     */
    public function get_canonical($test_url)
    {
    }
}
abstract class WP_Test_REST_TestCase extends \WP_UnitTestCase
{
    /**
     * Asserts that the REST API response has the specified error.
     *
     * @since 4.4.0
     * @since 6.6.0 Added the `$message` parameter.
     *
     * @param string|int                $code     Expected error code.
     * @param WP_REST_Response|WP_Error $response REST API response.
     * @param int                       $status   Optional. Status code.
     * @param string                    $message  Optional. Message to display when the assertion fails.
     */
    protected function assertErrorResponse($code, $response, $status = \null, $message = '')
    {
    }
}
abstract class WP_Test_REST_Controller_Testcase extends \WP_Test_REST_TestCase
{
    protected $server;
    public function set_up()
    {
    }
    public function tear_down()
    {
    }
    abstract public function test_register_routes();
    abstract public function test_context_param();
    abstract public function test_get_items();
    abstract public function test_get_item();
    abstract public function test_create_item();
    abstract public function test_update_item();
    abstract public function test_delete_item();
    abstract public function test_prepare_item();
    abstract public function test_get_item_schema();
    public function filter_rest_url_for_leading_slash($url, $path)
    {
    }
}
abstract class WP_Test_REST_Post_Type_Controller_Testcase extends \WP_Test_REST_Controller_Testcase
{
    protected function check_post_data($post, $data, $context, $links)
    {
    }
    protected function check_get_posts_response($response, $context = 'view')
    {
    }
    protected function check_get_post_response($response, $context = 'view')
    {
    }
    protected function check_create_post_response($response)
    {
    }
    protected function check_update_post_response($response)
    {
    }
    protected function set_post_data($args = array())
    {
    }
    protected function set_raw_post_data($args = array())
    {
    }
    /**
     * Overwrite the default protected title format.
     *
     * By default WordPress will show password protected posts with a title of
     * "Protected: %s", as the REST API communicates the protected status of a post
     * in a machine readable format, we remove the "Protected: " prefix.
     *
     * @return string
     */
    public function protected_title_format()
    {
    }
}
abstract class WP_Test_XML_TestCase extends \WP_UnitTestCase
{
    /**
     * Load XML from a string.
     *
     * @param string $xml
     * @param int    $options Bitwise OR of the {@link https://www.php.net/manual/en/libxml.constants.php libxml option constants}.
     *                        Default is 0.
     * @return DOMDocument The DOMDocument object loaded from the XML.
     */
    public function loadXML($xml, $options = 0)
    {
    }
    /**
     * Normalize an XML document to make comparing two documents easier.
     *
     * @param string $xml
     * @param int    $options Bitwise OR of the {@link https://www.php.net/manual/en/libxml.constants.php libxml option constants}.
     *                        Default is 0.
     * @return string The normalized form of `$xml`.
     */
    public function normalizeXML($xml, $options = 0)
    {
    }
    /**
     * Reports an error identified by `$message` if the namespace normalized form of the XML document in `$actualXml`
     * is equal to the namespace normalized form of the XML document in `$expectedXml`.
     *
     * This is similar to {@link https://phpunit.de/manual/6.5/en/appendixes.assertions.html#appendixes.assertions.assertXmlStringEqualsXmlString assertXmlStringEqualsXmlString()}
     * except that differences in namespace prefixes are normalized away, such that given
     * `$actualXml = "<root xmlns='urn:wordpress.org'><child/></root>";` and
     * `$expectedXml = "<ns0:root xmlns:ns0='urn:wordpress.org'><ns0:child></ns0:root>";`
     * then `$this->assertXMLEquals( $expectedXml, $actualXml )` will succeed.
     *
     * @param string $expectedXml
     * @param string $actualXml
     * @param string $message   Optional. Message to display when the assertion fails.
     */
    public function assertXMLEquals($expectedXml, $actualXml, $message = '')
    {
    }
    /**
     * Reports an error identified by `$message` if the namespace normalized form of the XML document in `$actualXml`
     * is not equal to the namespace normalized form of the XML document in `$expectedXml`.
     *
     * This is similar to {@link https://phpunit.de/manual/6.5/en/appendixes.assertions.html#appendixes.assertions.assertXmlStringEqualsXmlString assertXmlStringNotEqualsXmlString()}
     * except that differences in namespace prefixes are normalized away, such that given
     * `$actualXml = "<root xmlns='urn:wordpress.org'><child></root>";` and
     * `$expectedXml = "<ns0:root xmlns:ns0='urn:wordpress.org'><ns0:child/></ns0:root>";`
     * then `$this->assertXMLNotEquals( $expectedXml, $actualXml )` will fail.
     *
     * @param string $expectedXml
     * @param string $actualXml
     * @param string $message   Optional. Message to display when the assertion fails.
     */
    public function assertXMLNotEquals($expectedXml, $actualXml, $message = '')
    {
    }
}
abstract class WP_XMLRPC_UnitTestCase extends \WP_UnitTestCase
{
    /**
     * @var wp_xmlrpc_server
     */
    protected $myxmlrpcserver;
    public function set_up()
    {
    }
    public function tear_down()
    {
    }
    protected static function make_user_by_role($role)
    {
    }
}
class TracTickets
{
    /**
     * When open tickets for a Trac installation is requested, the results are stored here.
     *
     * @var array
     */
    protected static $trac_ticket_cache = array();
    /**
     * Checks if Trac ticket #$ticket_id is resolved.
     *
     * @return bool|null True if the ticket is resolved, false if not resolved, null on error.
     */
    public static function isTracTicketClosed($trac_url, $ticket_id)
    {
    }
    // phpcs:ignore WordPress.NamingConventions.ValidFunctionName.MethodNameInvalid
    public static function usingLocalCache()
    {
    }
    // phpcs:ignore WordPress.NamingConventions.ValidFunctionName.MethodNameInvalid
    public static function forcingKnownBugs()
    {
    }
}
/**
 * Helper class for testing code that involves actions and filters.
 *
 * Typical use:
 *
 *     $ma = new MockAction();
 *     add_action( 'foo', array( &$ma, 'action' ) );
 *
 * @since UT (3.7.0)
 *
 * @phpstan-type Hook_Event array{
 *     action?: non-empty-string,
 *     filter?: non-empty-string,
 *     hook_name: string|false,
 *     tag: string|false,
 *     args: list<mixed>,
 * }
 */
class MockAction
{
    /**
     * @var list<Hook_Event>
     */
    public $events;
    /**
     * @var bool
     */
    public $debug;
    /**
     * PHP5 constructor.
     *
     * @since UT (3.7.0)
     *
     * @param bool|int $debug
     */
    public function __construct($debug = 0)
    {
    }
    /**
     * @since UT (3.7.0)
     */
    public function reset(): void
    {
    }
    /**
     * @since UT (3.7.0)
     *
     * @global array<non-empty-string, non-negative-int> $wp_actions
     * @return string|false
     */
    public function current_filter()
    {
    }
    /**
     * @since UT (3.7.0)
     *
     * @template T
     * @param T $arg
     * @return T
     */
    public function action($arg)
    {
    }
    /**
     * @since UT (3.7.0)
     *
     * @template T
     * @param T $arg
     * @return T
     */
    public function action2($arg)
    {
    }
    /**
     * @since UT (3.7.0)
     *
     * @template T
     * @param T $arg
     * @return T
     */
    public function filter($arg)
    {
    }
    /**
     * @since UT (3.7.0)
     *
     * @template T
     * @param T $arg
     * @return T
     */
    public function filter2($arg)
    {
    }
    /**
     * @since UT (3.7.0)
     *
     * @no-named-arguments
     * @param string $arg
     * @return non-empty-string
     */
    public function filter_append($arg): string
    {
    }
    /**
     * Does not return the result, so it's safe to use with the 'all' filter.
     *
     * @since UT (3.7.0)
     *
     * @no-named-arguments
     * @param string $hook_name
     * @param mixed ...$args
     */
    public function filterall(string $hook_name, ...$args): void
    {
    }
    /**
     * Returns a list of all the actions, hook names and args.
     *
     * @since UT (3.7.0)
     *
     * @return list<Hook_Event>
     */
    public function get_events(): array
    {
    }
    /**
     * Returns a count of the number of times the action was called since the last reset.
     *
     * @since UT (3.7.0)
     *
     * @param string $hook_name Hook name.
     * @return non-negative-int
     */
    public function get_call_count($hook_name = ''): int
    {
    }
    /**
     * Returns an array of the hook names that triggered calls to this action.
     *
     * @since 6.1.0
     *
     * @return list<string|false>
     */
    public function get_hook_names(): array
    {
    }
    /**
     * Returns an array of the hook names that triggered calls to this action.
     *
     * @since UT (3.7.0)
     * @since 6.1.0 Turned into an alias for ::get_hook_names().
     *
     * @return list<string|false>
     */
    public function get_tags(): array
    {
    }
    /**
     * Returns an array of args passed in calls to this action.
     *
     * @since UT (3.7.0)
     *
     * @return list<list<mixed>>
     */
    public function get_args(): array
    {
    }
}
// Convert valid XML to an array tree structure.
// Kinda lame, but it works with a default PHP 4 installation.
class TestXMLParser
{
    public $xml;
    public $data = array();
    /**
     * PHP5 constructor.
     */
    public function __construct($in)
    {
    }
    public function parse($in)
    {
    }
    public function start_handler($parser, $name, $attributes)
    {
    }
    public function data_handler($parser, $data)
    {
    }
    public function end_handler($parser, $name)
    {
    }
}
/**
 * Use to create objects by yourself.
 */
class MockClass extends \stdClass
{
}
/**
 * Special class for exposing protected wpdb methods we need to access
 */
class WpdbExposedMethodsForTesting extends \wpdb
{
    public function __construct()
    {
    }
    public function __call($name, $arguments)
    {
    }
}
/**
 * Mock Event for testing.
 *
 * @package WordPress
 * @subpackage AI
 */
/**
 * Mock event class for testing the WP_AI_Client_Event_Dispatcher.
 *
 * The class name ends with 'Event' to test the suffix stripping behavior.
 *
 * @since 7.0.0
 */
class WP_AI_Client_Mock_Event
{
}
/**
 * Trait providing shared mock model creation methods for testing.
 *
 * @since 7.0.0
 */
trait WP_AI_Client_Mock_Model_Creation_Trait
{
    /**
     * Creates a test GenerativeAiResult for testing purposes.
     *
     * @param string $content Optional content for the response.
     * @return GenerativeAiResult
     */
    protected function create_test_result(string $content = 'Test response'): \WordPress\AiClient\Results\DTO\GenerativeAiResult
    {
    }
    /**
     * Creates a test model metadata instance for text generation.
     *
     * @param string $id   Optional model ID.
     * @param string $name Optional model name.
     * @return ModelMetadata
     */
    protected function create_test_text_model_metadata(string $id = 'test-text-model', string $name = 'Test Text Model'): \WordPress\AiClient\Providers\Models\DTO\ModelMetadata
    {
    }
    /**
     * Creates a test model metadata instance for image generation.
     *
     * @param string $id   Optional model ID.
     * @param string $name Optional model name.
     * @return ModelMetadata
     */
    protected function create_test_image_model_metadata(string $id = 'test-image-model', string $name = 'Test Image Model'): \WordPress\AiClient\Providers\Models\DTO\ModelMetadata
    {
    }
    /**
     * Creates a test model metadata instance for speech generation.
     *
     * @param string $id   Optional model ID.
     * @param string $name Optional model name.
     * @return ModelMetadata
     */
    protected function create_test_speech_model_metadata(string $id = 'test-speech-model', string $name = 'Test Speech Model'): \WordPress\AiClient\Providers\Models\DTO\ModelMetadata
    {
    }
    /**
     * Creates a test model metadata instance for text-to-speech conversion.
     *
     * @param string $id   Optional model ID.
     * @param string $name Optional model name.
     * @return ModelMetadata
     */
    protected function create_test_text_to_speech_model_metadata(string $id = 'test-text-to-speech-model', string $name = 'Test Text-to-Speech Model'): \WordPress\AiClient\Providers\Models\DTO\ModelMetadata
    {
    }
    /**
     * Creates a test model metadata instance for video generation.
     *
     * @param string $id   Optional model ID.
     * @param string $name Optional model name.
     * @return ModelMetadata
     */
    protected function create_test_video_model_metadata(string $id = 'test-video-model', string $name = 'Test Video Model'): \WordPress\AiClient\Providers\Models\DTO\ModelMetadata
    {
    }
    /**
     * Creates a mock text generation model using anonymous class.
     *
     * @param GenerativeAiResult $result   The result to return from generation.
     * @param ModelMetadata|null $metadata Optional metadata.
     * @return ModelInterface&TextGenerationModelInterface The mock model.
     */
    protected function create_mock_text_generation_model(\WordPress\AiClient\Results\DTO\GenerativeAiResult $result, ?\WordPress\AiClient\Providers\Models\DTO\ModelMetadata $metadata = \null): \WordPress\AiClient\Providers\Models\Contracts\ModelInterface
    {
    }
    /**
     * Creates a mock image generation model using anonymous class.
     *
     * @param GenerativeAiResult $result   The result to return from generation.
     * @param ModelMetadata|null $metadata Optional metadata.
     * @return ModelInterface&ImageGenerationModelInterface The mock model.
     */
    protected function create_mock_image_generation_model(\WordPress\AiClient\Results\DTO\GenerativeAiResult $result, ?\WordPress\AiClient\Providers\Models\DTO\ModelMetadata $metadata = \null): \WordPress\AiClient\Providers\Models\Contracts\ModelInterface
    {
    }
    /**
     * Creates a mock speech generation model using anonymous class.
     *
     * @param GenerativeAiResult $result   The result to return from generation.
     * @param ModelMetadata|null $metadata Optional metadata.
     * @return ModelInterface&SpeechGenerationModelInterface The mock model.
     */
    protected function create_mock_speech_generation_model(\WordPress\AiClient\Results\DTO\GenerativeAiResult $result, ?\WordPress\AiClient\Providers\Models\DTO\ModelMetadata $metadata = \null): \WordPress\AiClient\Providers\Models\Contracts\ModelInterface
    {
    }
    /**
     * Creates a mock text-to-speech conversion model using anonymous class.
     *
     * @param GenerativeAiResult $result   The result to return from conversion.
     * @param ModelMetadata|null $metadata Optional metadata.
     * @return ModelInterface&TextToSpeechConversionModelInterface The mock model.
     */
    protected function create_mock_text_to_speech_model(\WordPress\AiClient\Results\DTO\GenerativeAiResult $result, ?\WordPress\AiClient\Providers\Models\DTO\ModelMetadata $metadata = \null): \WordPress\AiClient\Providers\Models\Contracts\ModelInterface
    {
    }
    /**
     * Creates a mock video generation model using anonymous class.
     *
     * @param GenerativeAiResult $result   The result to return from generation.
     * @param ModelMetadata|null $metadata Optional metadata.
     * @return ModelInterface&VideoGenerationModelInterface The mock model.
     */
    protected function create_mock_video_generation_model(\WordPress\AiClient\Results\DTO\GenerativeAiResult $result, ?\WordPress\AiClient\Providers\Models\DTO\ModelMetadata $metadata = \null): \WordPress\AiClient\Providers\Models\Contracts\ModelInterface
    {
    }
    /**
     * Creates a mock text generation model that throws an exception.
     *
     * @param Exception          $exception The exception to throw from generation.
     * @param ModelMetadata|null $metadata  Optional metadata.
     * @return ModelInterface&TextGenerationModelInterface The mock model.
     */
    protected function create_mock_text_generation_model_with_exception(\Exception $exception, ?\WordPress\AiClient\Providers\Models\DTO\ModelMetadata $metadata = \null): \WordPress\AiClient\Providers\Models\Contracts\ModelInterface
    {
    }
}
/**
 * Mock provider availability with a controllable flag.
 *
 * @since 7.0.0
 */
class Mock_Connectors_Test_Provider_Availability implements \WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface
{
    /**
     * Whether the provider should report as configured.
     *
     * @var bool
     */
    public static bool $is_configured = \true;
    /**
     * Checks if the provider is configured.
     *
     * @return bool
     */
    public function isConfigured(): bool
    {
    }
}
/**
 * Mock model metadata directory that returns an empty list.
 *
 * @since 7.0.0
 */
class Mock_Connectors_Test_Model_Metadata_Directory implements \WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface
{
    /**
     * Lists model metadata.
     *
     * @return array Empty array.
     */
    public function listModelMetadata(): array
    {
    }
    /**
     * Checks if a model exists.
     *
     * @param string $model_id The model ID.
     * @return bool Always false.
     */
    public function hasModelMetadata(string $model_id): bool
    {
    }
    /**
     * Gets model metadata.
     *
     * @param string $model_id The model ID.
     * @throws \InvalidArgumentException Always, as no models are available.
     */
    public function getModelMetadata(string $model_id): \WordPress\AiClient\Providers\Models\DTO\ModelMetadata
    {
    }
}
/**
 * Minimal mock provider for testing connector functions that interact
 * with the AI Client registry.
 *
 * Uses API key authentication and delegates availability to
 * Mock_Connectors_Test_Provider_Availability so tests can toggle
 * the configured state.
 *
 * @since 7.0.0
 */
class Mock_Connectors_Test_Provider extends \WordPress\AiClient\Providers\AbstractProvider
{
    /**
     * Creates the provider metadata.
     *
     * @return ProviderMetadata
     */
    protected static function createProviderMetadata(): \WordPress\AiClient\Providers\DTO\ProviderMetadata
    {
    }
    /**
     * Creates the provider availability checker.
     *
     * @return ProviderAvailabilityInterface
     */
    protected static function createProviderAvailability(): \WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface
    {
    }
    /**
     * Creates the model metadata directory.
     *
     * @return ModelMetadataDirectoryInterface
     */
    protected static function createModelMetadataDirectory(): \WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface
    {
    }
    /**
     * Creates a model instance.
     *
     * @param ModelMetadata    $model_metadata    The model metadata.
     * @param ProviderMetadata $provider_metadata The provider metadata.
     * @throws \RuntimeException Always, as model creation is not needed for these tests.
     */
    protected static function createModel(\WordPress\AiClient\Providers\Models\DTO\ModelMetadata $model_metadata, \WordPress\AiClient\Providers\DTO\ProviderMetadata $provider_metadata): \WordPress\AiClient\Providers\Models\Contracts\ModelInterface
    {
    }
}
/**
 * Trait providing a mock AI provider for testing connector functions.
 *
 * Registers a mock provider in the AI Client singleton registry with
 * controllable availability. Tests can toggle the configured state via
 * set_mock_provider_configured().
 *
 * @since 7.0.0
 */
trait WP_AI_Client_Mock_Provider_Trait
{
    /**
     * Registers the mock provider in the AI Client registry.
     *
     * Safe to call multiple times; skips registration if already done.
     * Must be called from set_up_before_class() after parent::set_up_before_class().
     */
    private static function register_mock_connectors_provider(): void
    {
    }
    /**
     * Sets whether the mock provider reports as configured.
     *
     * @param bool $is_configured Whether the provider should be configured.
     */
    private static function set_mock_provider_configured(bool $is_configured): void
    {
    }
    /**
     * Unregisters the mock provider's connector setting.
     *
     * Reverses the side effect of _wp_register_default_connector_settings()
     * for the mock provider so that subsequent test classes start with a clean slate.
     * Must be called from tear_down_after_class() after running tests.
     */
    private static function unregister_mock_connector_setting(): void
    {
    }
}
/**
 * Trait for registering test abilities used across AI Client test classes.
 *
 * @package WordPress\Tests
 */
trait WP_AI_Client_Test_Abilities_Trait
{
    /**
     * Registers test ability category and abilities.
     *
     * Safe to call multiple times; skips registration if already done.
     * Must be called from set_up_before_class() after parent::set_up_before_class().
     */
    private static function register_test_abilities()
    {
    }
    /**
     * Unregisters test ability category and abilities.
     *
     * Safe to call multiple times; skips unregistration if already done.
     * Must be called from tear_down_after_class() before parent::tear_down_after_class().
     */
    private static function unregister_test_abilities()
    {
    }
}
function wp_tests_options($value)
{
}
/**
 * Generates representation of the semantic HTML tree structure.
 *
 * This is inspired by the representation used by the HTML5lib tests. It's been extended here for
 * blocks to render the semantic structure of blocks and their attributes.
 * The order of attributes and class names is normalized both for HTML tags and blocks,
 * as is the whitespace in HTML tags' style attribute.
 *
 * For example, consider the following block markup:
 *
 *     <!-- wp:separator {"className":"is-style-default has-custom-classname","style":{"spacing":{"margin":{"top":"50px","bottom":"50px"}}},"backgroundColor":"accent-1"} -->
 *         <hr class="wp-block-separator is-style-default has-custom-classname" style="margin-top: 50px; margin-bottom: 50px" />
 *     <!-- /wp:separator -->
 *
 * This will be represented as:
 *
 *     BLOCK["core/separator"]
 *       {
 *         "backgroundColor": "accent-1",
 *         "className": "has-custom-classname is-style-default",
 *         "style": {
 *           "spacing": {
 *             "margin": {
 *               "top": "50px",
 *               "bottom": "50px"
 *             }
 *           }
 *         }
 *       }
 *       <hr>
 *         class="has-custom-classname is-style-default wp-block-separator"
 *         style="margin-top:50px;margin-bottom:50px;"
 *
 *
 * @link https://github.com/web-platform-tests/wpt/blob/master/html/syntax/parsing/resources/README.md
 *
 * @since 6.9.0
 *
 * @throws WP_HTML_Unsupported_Exception|Exception If the markup could not be parsed.
 *
 * @param string      $html             Given test HTML.
 * @param string|null $fragment_context Context element in which to parse HTML, such as BODY or SVG.
 * @return string Tree structure of parsed HTML, if supported.
 */
function build_visual_html_tree(string $html, ?string $fragment_context): string
{
}
/**
 * Retrieves PHPUnit runner version.
 *
 * @return string|int The version number, or 0 if PHPUnit is not loaded.
 */
function tests_get_phpunit_version()
{
}
/**
 * Resets various `$_SERVER` variables that can get altered during tests.
 */
function tests_reset__SERVER()
{
}
/**
 * Adds hooks before loading WP.
 *
 * @since UT (3.7.0)
 *
 * @see add_filter()
 * @global WP_Hook[] $wp_filter A multidimensional array of all hooks and the callbacks hooked to them.
 *
 * @param string   $hook_name     The name of the filter to add the callback to.
 * @param callable $callback      The callback to be run when the filter is applied.
 * @param int      $priority      Optional. Used to specify the order in which the functions
 *                                associated with a particular action are executed.
 *                                Lower numbers correspond with earlier execution,
 *                                and functions with the same priority are executed
 *                                in the order in which they were added to the action. Default 10.
 * @param int      $accepted_args Optional. The number of arguments the function accepts. Default 1.
 * @return true Always returns true.
 */
function tests_add_filter($hook_name, $callback, $priority = 10, $accepted_args = 1)
{
}
/**
 * Generates a unique function ID based on the given arguments.
 *
 * @since UT (3.7.0)
 *
 * @see _wp_filter_build_unique_id()
 *
 * @param string                $hook_name Unused. The name of the filter to build ID for.
 * @param callable|string|array $callback  The callback to generate ID for. The callback may
 *                                         or may not exist.
 * @param int                   $priority  Unused. The order in which the functions
 *                                         associated with a particular action are executed.
 * @return string|null Unique function ID for usage as array key, or null if it couldn't be determined.
 */
function _test_filter_build_unique_id($hook_name, $callback, $priority)
{
}
/**
 * Deletes all data from the database, except:
 * - The default category.
 * - The default user.
 */
function _delete_all_data()
{
}
/**
 * Deletes all posts from the database.
 */
function _delete_all_posts()
{
}
/**
 * Handles the WP die handler by outputting the given values as text.
 *
 * @since UT (3.7.0)
 * @since 6.1.0 The `$message` parameter can accept a `WP_Error` object.
 *
 * @param string|WP_Error $message Error message or WP_Error object.
 * @param string          $title   Error title.
 * @param array           $args    Arguments passed to wp_die().
 */
function _wp_die_handler($message, $title = '', $args = array())
{
}
/**
 * Disables the WP die handler.
 *
 * @since UT (3.7.0)
 */
function _disable_wp_die()
{
}
/**
 * Enables the WP die handler.
 *
 * @since UT (3.7.0)
 */
function _enable_wp_die()
{
}
/**
 * Returns the die handler.
 *
 * @since UT (3.7.0)
 *
 * @return string The die handler.
 */
function _wp_die_handler_filter()
{
}
/**
 * Returns the die handler.
 *
 * @since 4.9.0
 *
 * @return string The die handler.
 */
function _wp_die_handler_filter_exit()
{
}
/**
 * Dies without an exit.
 *
 * @since 4.0.0
 * @since 6.1.0 The `$message` parameter can accept a `WP_Error` object.
 *
 * @param string|WP_Error $message Error message or WP_Error object.
 * @param string          $title   Error title.
 * @param array           $args    Arguments passed to wp_die().
 */
function _wp_die_handler_txt($message, $title, $args)
{
}
/**
 * Dies with an exit.
 *
 * @since 4.9.0
 * @since 6.1.0 The `$message` parameter can accept a `WP_Error` object.
 *
 * @param string|WP_Error $message Error message or WP_Error object.
 * @param string          $title   Error title.
 * @param array           $args    Arguments passed to wp_die().
 */
function _wp_die_handler_exit($message, $title, $args)
{
}
/**
 * Set a permalink structure.
 *
 * Hooked as a callback to the 'populate_options' action, we use this function to set a permalink structure during
 * `wp_install()`, so that WP doesn't attempt to do a time-consuming remote request.
 *
 * @since 4.2.0
 */
function _set_default_permalink_structure_for_tests()
{
}
/**
 * Helper used with the `upload_dir` filter to remove the /year/month sub directories from the uploads path and URL.
 *
 * @return array The altered array.
 */
function _upload_dir_no_subdir($uploads)
{
}
/**
 * Helper used with the `upload_dir` filter to set https upload URL.
 *
 * @return array The altered array.
 */
function _upload_dir_https($uploads)
{
}
/**
 * Builds the upload base URL used throughout the test suite.
 *
 * @param string $path   Path/filename to append after the uploads URL. No leading slash needed.
 * @param string $scheme URL scheme, 'http' or 'https'.
 * @return string The upload URL.
 */
function _upload_get_url($path = '', $scheme = 'http')
{
}
/**
 * Use the Spy_REST_Server class for the REST server.
 *
 * @return string The server class name.
 */
function _wp_rest_server_class_filter()
{
}
/**
 * After the init action has been run once, trying to re-register block types can cause
 * _doing_it_wrong warnings. To avoid this, unhook the block registration functions.
 *
 * @since 5.0.0
 */
function _unhook_block_registration()
{
}
/**
 * After the init action has been run once, trying to re-register font collections can cause
 * errors. To avoid this, unhook the font registration functions.
 *
 * @since 6.5.0
 */
function _unhook_font_registration()
{
}
/**
 * After the init action has been run once, trying to re-register icon collections and icons
 * can cause errors. To avoid this, unhook the icon registration functions.
 *
 * @since 7.1.0
 */
function _unhook_icon_registration()
{
}
/**
 * After the init action has been run once, trying to re-register connector settings can cause
 * duplicate registrations. To avoid this, unhook the connector registration functions.
 *
 * @since 7.0.0
 */
function _unhook_connector_registration()
{
}
/**
 * Before the abilities API categories init action runs, unhook the core ability
 * categories registration function to prevent core categories from being registered
 * during tests.
 *
 * @since 6.9.0
 */
function _unhook_core_ability_categories_registration()
{
}
/**
 * Before the abilities API init action runs, unhook the core abilities
 * registration function to prevent core abilities from being registered during tests.
 *
 * @since 6.9.0
 */
function _unhook_core_abilities_registration()
{
}
/**
 * Helper method to return the global phpmailer instance defined in the bootstrap
 *
 * @since 4.4.0
 *
 * @return MockPHPMailer|false
 */
function tests_retrieve_phpmailer_instance()
{
}
/**
 * Helper method to reset the phpmailer instance.
 *
 * @since 4.6.0
 *
 * @return bool
 */
function reset_phpmailer_instance()
{
}
/**
 * Legacy plural form function.
 *
 * @param int $nplurals
 * @param string $expression
 */
function tests_make_plural_form_function($nplurals, $expression)
{
}
// Misc help functions and utilities.
/**
 * Returns a string of the required length containing random characters. Note that
 * the maximum possible string length is 32.
 *
 * @param int $length Optional. The required length. Default 32.
 * @return string The string.
 */
function rand_str($length = 32)
{
}
/**
 * Returns a string of the required length containing random characters.
 *
 * @param int $length The required length.
 * @return string The string.
 */
function rand_long_str($length)
{
}
/**
 * Strips leading and trailing whitespace from each line in the string.
 *
 * @param string $txt The text.
 * @return string Text with line-leading and line-trailing whitespace stripped.
 */
function strip_ws($txt)
{
}
/**
 * Converts an XML string into an array tree structure.
 *
 * The output of this function can be passed to xml_find() to find nodes by their path.
 *
 * @param string $in The XML string.
 * @return array XML as an array.
 */
function xml_to_array($in)
{
}
/**
 * Finds XML nodes by a given "path".
 *
 * Example usage:
 *
 *     $tree = xml_to_array( $rss );
 *     $items = xml_find( $tree, 'rss', 'channel', 'item' );
 *
 * @param array     $tree     An array tree structure of XML, typically from xml_to_array().
 * @param string ...$elements Names of XML nodes to create a "path" to find within the XML.
 * @return array Array of matching XML node information.
 */
function xml_find($tree, ...$elements)
{
}
function xml_join_atts($atts)
{
}
function xml_array_dumbdown(&$data)
{
}
function dmp(...$args)
{
}
function dmp_filter($a)
{
}
/**
 * Gets the output buffer for invoking the provided callback.
 *
 * @param callable $callback Callback.
 * @param mixed[]  $args     Arguments.
 * @return string Captured output.
 */
function get_echo(callable $callback, array $args = array()): string
{
}
/*
 * Recursively generate some quick assertEquals() tests based on an array.
 * Keep assertEquals() in the generated output: this helper is scaffolding for
 * exploratory fixtures and is not used by the active test suite.
 */
function gen_tests_array($name, $expected_data)
{
}
/**
 * Drops all tables from the WordPress database.
 */
function drop_tables()
{
}
function print_backtrace()
{
}
// Mask out any input fields matching the given name.
function mask_input_value($in, $name = '_wpnonce')
{
}
/**
 * Removes the post type and its taxonomy associations.
 */
function _unregister_post_type($cpt_name)
{
}
function _unregister_taxonomy($taxonomy_name)
{
}
/**
 * Unregister a post status.
 *
 * @since 4.2.0
 *
 * @param string $status
 */
function _unregister_post_status($status)
{
}
function _cleanup_query_vars()
{
}
function _clean_term_filters()
{
}
/**
 * Determine approximate backtrack count when running PCRE.
 *
 * @return int The backtrack count.
 */
function benchmark_pcre_backtracking($pattern, $subject, $strategy)
{
}
function test_rest_expand_compact_links($links)
{
}