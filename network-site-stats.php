<?php
/*
Plugin Name: Network Site Stats
Description: Show stats of all sites in Multisite
Version: 1.0
Author: Your Name
Network: true
*/

// Tạo menu trong Network Admin
add_action('network_admin_menu', 'nss_add_menu');

function nss_add_menu() {
    add_menu_page(
        'Network Stats',
        'Network Stats',
        'manage_network',
        'network-site-stats',
        'nss_display_page'
    );
}

// Hiển thị nội dung
function nss_display_page() {
    ?>
    <div class="wrap">
        <h1>Network Site Statistics</h1>

        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Site Name</th>
                <th>Post Count</th>
                <th>Latest Post</th>
            </tr>

            <?php
            $sites = get_sites();

            foreach ($sites as $site) {
                $blog_id = $site->blog_id;

                switch_to_blog($blog_id);

                // Lấy tên site
                $blog_name = get_bloginfo('name');

                // Đếm số bài viết
                $post_count = wp_count_posts()->publish;

                // Lấy bài mới nhất
                $latest_post = get_posts([
                    'numberposts' => 1
                ]);

                $latest_date = $latest_post ? $latest_post[0]->post_date : 'No posts';

                restore_current_blog();
                ?>

                <tr>
                    <td><?php echo $blog_id; ?></td>
                    <td><?php echo $blog_name; ?></td>
                    <td><?php echo $post_count; ?></td>
                    <td><?php echo $latest_date; ?></td>
                </tr>

                <?php
            }
            ?>
        </table>
    </div>
    <?php
}