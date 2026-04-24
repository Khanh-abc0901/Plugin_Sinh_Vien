<?php
/**
 * Class Student_Meta
 * Handles Custom Meta Boxes for the 'sinh_vien' post type.
 */

if ( ! class_exists( 'Student_Meta' ) ) {
	class Student_Meta {

		public function __construct() {
			add_action( 'add_meta_boxes', array( $this, 'add_student_meta_boxes' ) );
			add_action( 'save_post', array( $this, 'save_student_meta_data' ) );
		}

		/**
		 * Register Meta Box
		 */
		public function add_student_meta_boxes() {
			add_meta_box(
				'student_details',
				__( 'Thông tin chi tiết sinh viên', 'student-manager' ),
				array( $this, 'render_student_meta_box' ),
				'sinh_vien',
				'normal',
				'high'
			);
		}

		/**
		 * Render Meta Box Content
		 */
		public function render_student_meta_box( $post ) {
			// Add Nonce for security
			wp_nonce_field( 'save_student_meta_data', 'student_meta_nonce' );

			// Get existing values
			$mssv  = get_post_meta( $post->ID, '_student_mssv', true );
			$class = get_post_meta( $post->ID, '_student_class', true );
			$dob   = get_post_meta( $post->ID, '_student_dob', true );

			$classes = array(
				'CNTT'      => 'Công nghệ thông tin',
				'Kinh tế'   => 'Kinh tế',
				'Marketing' => 'Marketing',
				'Ngoại ngữ' => 'Ngoại ngữ',
			);

			?>
			<div class="sm-meta-box-container">
				<p>
					<label for="student_mssv"><strong><?php _e( 'Mã số sinh viên (MSSV):', 'student-manager' ); ?></strong></label><br>
					<input type="text" id="student_mssv" name="student_mssv" value="<?php echo esc_attr( $mssv ); ?>" class="widefat">
				</p>
				<p>
					<label for="student_class"><strong><?php _e( 'Lớp/Chuyên ngành:', 'student-manager' ); ?></strong></label><br>
					<select id="student_class" name="student_class" class="widefat">
						<option value=""><?php _e( '-- Chọn lớp --', 'student-manager' ); ?></option>
						<?php foreach ( $classes as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $class, $key ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p>
					<label for="student_dob"><strong><?php _e( 'Ngày sinh:', 'student-manager' ); ?></strong></label><br>
					<input type="date" id="student_dob" name="student_dob" value="<?php echo esc_attr( $dob ); ?>" class="widefat">
				</p>
			</div>
			<?php
		}

		/**
		 * Save Meta Box Data
		 */
		public function save_student_meta_data( $post_id ) {
			// Check if nonce is set
			if ( ! isset( $_POST['student_meta_nonce'] ) ) {
				return;
			}

			// Verify nonce
			if ( ! wp_verify_nonce( $_POST['student_meta_nonce'], 'save_student_meta_data' ) ) {
				return;
			}

			// Check autosave
			if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
				return;
			}

			// Check permissions
			if ( isset( $_POST['post_type'] ) && 'sinh_vien' === $_POST['post_type'] ) {
				if ( ! current_user_can( 'edit_page', $post_id ) ) {
					return;
				}
			}

			// Sanitize and save data
			if ( isset( $_POST['student_mssv'] ) ) {
				update_post_meta( $post_id, '_student_mssv', sanitize_text_field( $_POST['student_mssv'] ) );
			}

			if ( isset( $_POST['student_class'] ) ) {
				update_post_meta( $post_id, '_student_class', sanitize_text_field( $_POST['student_class'] ) );
			}

			if ( isset( $_POST['student_dob'] ) ) {
				update_post_meta( $post_id, '_student_dob', sanitize_text_field( $_POST['student_dob'] ) );
			}
		}
	}
}

new Student_Meta();
