<?php
/**
 * Class Student_Shortcode
 * Handles the [danh_sach_sinh_vien] shortcode.
 */

if ( ! class_exists( 'Student_Shortcode' ) ) {
	class Student_Shortcode {

		public function __construct() {
			add_shortcode( 'danh_sach_sinh_vien', array( $this, 'render_student_list_shortcode' ) );
		}

		public function render_student_list_shortcode() {
			$args = array(
				'post_type'      => 'sinh_vien',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			);

			$query = new WP_Query( $args );

			ob_start();

			if ( $query->have_posts() ) {
				?>
				<div class="sm-table-wrapper">
					<table class="sm-student-table">
						<thead>
							<tr>
								<th><?php _e( 'STT', 'student-manager' ); ?></th>
								<th><?php _e( 'MSSV', 'student-manager' ); ?></th>
								<th><?php _e( 'Họ tên', 'student-manager' ); ?></th>
								<th><?php _e( 'Lớp/Chuyên ngành', 'student-manager' ); ?></th>
								<th><?php _e( 'Ngày sinh', 'student-manager' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							$stt = 1;
							while ( $query->have_posts() ) {
								$query->the_post();
								$post_id = get_the_ID();
								$mssv    = get_post_meta( $post_id, '_student_mssv', true );
								$class   = get_post_meta( $post_id, '_student_class', true );
								$dob     = get_post_meta( $post_id, '_student_dob', true );

								// Format date
								$dob_formatted = $dob ? date( 'd/m/Y', strtotime( $dob ) ) : '-';
								?>
								<tr>
									<td><?php echo $stt ++; ?></td>
									<td class="mssv-cell"><?php echo esc_html( $mssv ); ?></td>
									<td class="name-cell"><?php the_title(); ?></td>
									<td><?php echo esc_html( $class ); ?></td>
									<td><?php echo esc_html( $dob_formatted ); ?></td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
				</div>
				<?php
				wp_reset_postdata();
			} else {
				echo '<p class="sm-no-students">' . __( 'Không có sinh viên nào được tìm thấy.', 'student-manager' ) . '</p>';
			}

			return ob_get_clean();
		}
	}
}

new Student_Shortcode();
