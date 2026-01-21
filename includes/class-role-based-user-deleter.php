<?php
/**
 * Class RoleBasedUserDeleter
 *
 * This class handles the user deletion functionality based on selected user roles.
 */
class RoleBasedUserDeleter {

    /**
     * Constructor to initialize the class and set up hooks.
     */
    public function __construct() {
        // Hook to add the admin menu.
        add_action('admin_menu', array($this, 'add_admin_menu'));
        // Hook to handle the form submission.
        add_action('admin_post_delete_users', array($this, 'delete_users_by_role'));
    }

    /**
     * Add admin menu for the plugin.
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Role Based User Deleter', 'role-based-user-deleter'),
            __('User Deleter', 'role-based-user-deleter'),
            'manage_options',
            'role_based_user_deleter',
            array($this, 'render_admin_page'),
            'dashicons-trash',
            20
        );
    }

    /**
     * Render the admin page.
     */
    public function render_admin_page() {
        $deleted_count = null;
        
        // Verify nonce if we have a deleted_count parameter
        if (isset($_GET['deleted_count'])) {
            if (!isset($_GET['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'delete_users_action')) {
                wp_die(esc_html__('Security check failed.', 'role-based-user-deleter'));
            }
            
            $deleted_count = intval($_GET['deleted_count']);
        }
        ?>
        <div class="wrap rbud-container">
            <h1 class="rbud-title"><?php esc_html_e('Delete Users by Role', 'role-based-user-deleter'); ?></h1>
            <p class="rbud-warning">
                <?php esc_html_e('Warning: Please make sure before deleting users, as this action cannot be undone.', 'role-based-user-deleter'); ?>
            </p>
            <?php if ($deleted_count !== null): ?>
                <div class="rbud-success">
                    <?php
                    // Translators: %d is the number of users deleted.
                    printf( esc_html__('Successfully deleted %d users.', 'role-based-user-deleter'), intval($deleted_count) );
                    ?>
                </div>
            <?php endif; ?>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="rbud-form">
                <input type="hidden" name="action" value="delete_users">
                <?php wp_nonce_field('delete_users_nonce', '_wpnonce', true, true); ?>
                <label for="user_role" class="rbud-label"><?php esc_html_e('Select User Role:', 'role-based-user-deleter'); ?></label>
                <select name="user_role" id="user_role" class="rbud-select">
                    <?php
                    $roles = get_editable_roles();
                    foreach ($roles as $role => $details) {
                        // Exclude the Administrator role.
                        if ($role === 'administrator') {
                            continue;
                        }
                        $user_count = count(get_users(array('role' => $role)));
                        echo '<option value="' . esc_attr($role) . '">' . esc_html($details['name']) . ' (' . esc_html($user_count) . ')</option>';
                    }
                    ?>
                </select>
                <input type="submit" value="<?php esc_attr_e('Delete Users', 'role-based-user-deleter'); ?>" class="button button-primary rbud-button">
            </form>

            <!-- Buy Me a Coffee Section -->
            <div class="rbud-coffee-section">
                <h2 class="rbud-coffee-title"><?php esc_html_e('Support This Plugin', 'role-based-user-deleter'); ?></h2>
                <p class="rbud-coffee-text">
                    <?php esc_html_e('If you find this plugin helpful, consider buying me a coffee to support my work. Your support inspires me to create more awesome plugins!', 'role-based-user-deleter'); ?>
                </p>
                <a href="<?php echo esc_url('https://buymeacoffee.com/3ssakibhasg'); ?>" target="_blank" rel="noopener noreferrer" class="rbud-coffee-button">
                    <?php esc_html_e('Buy Me a Coffee', 'role-based-user-deleter'); ?>
                </a>
            </div>

            <!-- Web Design and Development Services Section -->
            <div class="rbud-services-section">
                <h2 class="rbud-services-title"><?php esc_html_e('Need Web Design or Development Services?', 'role-based-user-deleter'); ?></h2>
                <p class="rbud-services-text">
                    <?php esc_html_e('I offer professional web design, development, and management services. If you are interested in hiring me, feel free to reach out!', 'role-based-user-deleter'); ?>
                </p>
                <p class="rbud-services-contact">
                    <?php esc_html_e('Contact me at:', 'role-based-user-deleter'); ?> 
                    <a href="<?php echo esc_url('mailto:3s.sakibhasan@gmail.com'); ?>"><?php echo esc_html('3s.sakibhasan@gmail.com'); ?></a>
                </p>
            </div>
        </div>
        <?php
    }

    /**
     * Delete users based on the selected role.
     */
    public function delete_users_by_role() {
        // Verify nonce first
        if (!isset($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'delete_users_nonce')) {
            wp_die(esc_html__('Security check failed. Please try again.', 'role-based-user-deleter'));
        }

        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have sufficient permissions to perform this action.', 'role-based-user-deleter'));
        }

        // Validate and sanitize input
        if (!isset($_POST['user_role'])) {
            wp_die(esc_html__('No user role selected.', 'role-based-user-deleter'));
        }

        $role = sanitize_text_field(wp_unslash($_POST['user_role']));
        
        // Get users with the selected role
        $users = get_users(array(
            'role' => $role,
            'fields' => 'ID'
        ));
        
        $deleted_count = 0;

        foreach ($users as $user_id) {
            if (wp_delete_user($user_id)) {
                $deleted_count++;
            }
        }

        // Safe redirect with sanitized parameter
        wp_safe_redirect(
            add_query_arg(
                array(
                    'page' => 'role_based_user_deleter',
                    'deleted_count' => $deleted_count,
                    '_wpnonce' => wp_create_nonce('delete_users_action')
                ),
                admin_url('admin.php')
            )
        );
        exit;
    }
}