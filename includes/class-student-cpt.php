<?php
/**
 * Class Student_CPT
 * Registers the 'sinh_vien' Custom Post Type.
 */

if ( ! class_exists( 'Student_CPT' ) ) {
	class Student_CPT {

		public function __construct() {
			add_action( 'init', array( $this, 'register_student_cpt' ) );
		}

		public function register_student_cpt() {
			$labels = array(
				'name'               => _x( 'Sinh viên', 'Post Type General Name', 'student-manager' ),
				'singular_name'      => _x( 'Sinh viên', 'Post Type Singular Name', 'student-manager' ),
				'menu_name'          => __( 'Sinh viên', 'student-manager' ),
				'parent_item_colon'  => __( 'Sinh viên cha:', 'student-manager' ),
				'all_items'          => __( 'Tất cả sinh viên', 'student-manager' ),
				'view_item'          => __( 'Xem sinh viên', 'student-manager' ),
				'add_new_item'       => __( 'Thêm sinh viên mới', 'student-manager' ),
				'add_new'            => __( 'Thêm mới', 'student-manager' ),
				'edit_item'          => __( 'Chỉnh sửa sinh viên', 'student-manager' ),
				'update_item'        => __( 'Cập nhật sinh viên', 'student-manager' ),
				'search_items'       => __( 'Tìm kiếm sinh viên', 'student-manager' ),
				'not_found'          => __( 'Không tìm thấy sinh viên', 'student-manager' ),
				'not_found_in_trash' => __( 'Không tìm thấy trong thùng rác', 'student-manager' ),
			);

			$args = array(
				'label'               => __( 'sinh_vien', 'student-manager' ),
				'description'         => __( 'Thông tin sinh viên', 'student-manager' ),
				'labels'              => $labels,
				'supports'            => array( 'title', 'editor' ),
				'hierarchical'        => false,
				'public'              => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => true,
				'show_in_admin_bar'   => true,
				'menu_position'       => 5,
				'menu_icon'           => 'dashicons-welcome-learn-more',
				'can_export'          => true,
				'has_archive'         => true,
				'exclude_from_search' => false,
				'publicly_queryable'  => true,
				'capability_type'     => 'post',
			);

			register_post_type( 'sinh_vien', $args );
		}
	}
}

new Student_CPT();
