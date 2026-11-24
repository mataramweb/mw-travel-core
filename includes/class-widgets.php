<?php
/**
 * Classic WordPress widgets for Travel Core.
 * Menyediakan widget Tour Populer dan Tour per Kategori dengan gaya
 * ringkas yang selaras dengan sidebar Blog MW Engine.
 *
 * @package Travel_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render compact tour list for widgets.
 *
 * @param WP_Query $query Prepared query.
 * @return bool True when the list was rendered.
 */
function travel_core_render_tour_widget_list( $query ) {
	if ( ! $query instanceof WP_Query || ! $query->have_posts() ) {
		return false;
	}

	echo '<ol class="tc-tour-mini-list">';
	$rank = 0;
	while ( $query->have_posts() ) :
		$query->the_post();
		$rank++;
		$post_id   = get_the_ID();
		$permalink = get_permalink( $post_id );
		$durasi    = (string) get_post_meta( $post_id, 'durasi', true );
		$harga     = (string) get_post_meta( $post_id, 'harga', true );
		$meta      = array();

		if ( '' !== trim( $durasi ) ) {
			$meta[] = esc_html( $durasi );
		}
		if ( '' !== trim( $harga ) ) {
			$meta[] = '<span class="tc-tour-mini-price">' . esc_html( $harga ) . '</span>';
		}
		if ( empty( $meta ) ) {
			$terms = get_the_terms( $post_id, 'tour-categories' );
			if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
				$meta[] = esc_html( $terms[0]->name );
			}
		}
		?>
		<li class="tc-tour-mini-item">
			<span class="tc-tour-mini-rank" aria-hidden="true"><?php echo esc_html( str_pad( (string) $rank, 2, '0', STR_PAD_LEFT ) ); ?></span>
			<a class="tc-tour-mini-thumb" href="<?php echo esc_url( $permalink ); ?>" tabindex="-1" aria-hidden="true">
				<?php if ( has_post_thumbnail( $post_id ) ) : ?>
					<?php echo get_the_post_thumbnail( $post_id, 'thumbnail', array( 'loading' => 'lazy', 'alt' => get_the_title( $post_id ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup attachment WordPress. ?>
				<?php else : ?>
					<span class="tc-tour-mini-thumb-placeholder" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"></rect><circle cx="8.5" cy="9.5" r="1.5"></circle><path d="m21 16-5-5L5 20"></path></svg>
					</span>
				<?php endif; ?>
			</a>
			<div class="tc-tour-mini-body">
				<a class="tc-tour-mini-title" href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a>
				<?php if ( ! empty( $meta ) ) : ?>
					<span class="tc-tour-mini-meta">
						<?php echo implode( '<span class="tc-tour-mini-sep" aria-hidden="true">•</span>', $meta ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped per part above. ?>
					</span>
				<?php endif; ?>
			</div>
		</li>
		<?php
	endwhile;
	echo '</ol>';

	wp_reset_postdata();

	return true;
}

/**
 * Widget: Tour Populer.
 */
class Travel_Core_Popular_Tours_Widget extends WP_Widget {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			'tc_popular_tours',
			__( 'Travel Core: Tour Populer', 'travel-core' ),
			array(
				'classname'                   => 'tc-tours-widget',
				'description'                 => __( 'Daftar paket tour populer dengan thumbnail dan harga.', 'travel-core' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/**
	 * Output widget.
	 *
	 * @param array $args     Sidebar args.
	 * @param array $instance Widget instance.
	 */
	public function widget( $args, $instance ) {
		$title  = ! empty( $instance['title'] ) ? (string) $instance['title'] : __( 'Paket Tour Populer', 'travel-core' );
		$number = $this->normalize_number( isset( $instance['number'] ) ? $instance['number'] : 4 );

		$query = new WP_Query(
			array(
				'post_type'           => 'packages',
				'post_status'         => 'publish',
				'posts_per_page'      => $number,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => array(
					'comment_count' => 'DESC',
					'date'          => 'DESC',
				),
			)
		);

		if ( ! $query->have_posts() ) {
			return;
		}

		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sidebar markup.

		if ( '' !== $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sidebar markup.
		}

		travel_core_render_tour_widget_list( $query );

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sidebar markup.
	}

	/**
	 * Save widget settings.
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Old settings.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$instance           = $old_instance;
		$instance['title']  = sanitize_text_field( isset( $new_instance['title'] ) ? $new_instance['title'] : '' );
		$instance['number'] = $this->normalize_number( isset( $new_instance['number'] ) ? $new_instance['number'] : 4 );

		return $instance;
	}

	/**
	 * Admin form.
	 *
	 * @param array $instance Widget instance.
	 */
	public function form( $instance ) {
		$title  = isset( $instance['title'] ) ? (string) $instance['title'] : __( 'Paket Tour Populer', 'travel-core' );
		$number = $this->normalize_number( isset( $instance['number'] ) ? $instance['number'] : 4 );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Judul', 'travel-core' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Jumlah tour', 'travel-core' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" min="1" max="10" step="1" value="<?php echo esc_attr( (string) $number ); ?>">
		</p>
		<?php
	}

	/**
	 * Clamp item count.
	 *
	 * @param mixed $value Raw value.
	 * @return int
	 */
	private function normalize_number( $value ) {
		return max( 1, min( 10, absint( $value ) ) );
	}
}

/**
 * Widget: Tour per Kategori.
 */
class Travel_Core_Tours_By_Category_Widget extends WP_Widget {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			'tc_tours_by_category',
			__( 'Travel Core: Tour per Kategori', 'travel-core' ),
			array(
				'classname'                   => 'tc-tours-category-widget',
				'description'                 => __( 'Menampilkan paket tour dari kategori tertentu.', 'travel-core' ),
				'customize_selective_refresh' => true,
			)
		);
	}

	/**
	 * Output widget.
	 *
	 * @param array $args     Sidebar args.
	 * @param array $instance Widget instance.
	 */
	public function widget( $args, $instance ) {
		$title    = ! empty( $instance['title'] ) ? (string) $instance['title'] : __( 'Paket Tour', 'travel-core' );
		$category = isset( $instance['category'] ) ? absint( $instance['category'] ) : 0;
		$number   = $this->normalize_number( isset( $instance['number'] ) ? $instance['number'] : 5 );

		$query_args = array(
			'post_type'           => 'packages',
			'post_status'         => 'publish',
			'posts_per_page'      => $number,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		);

		if ( $category > 0 ) {
			$query_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'tour-categories',
					'field'    => 'term_id',
					'terms'    => $category,
				),
			);
		}

		$query = new WP_Query( $query_args );

		if ( ! $query->have_posts() ) {
			return;
		}

		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sidebar markup.

		if ( '' !== $title ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sidebar markup.
		}

		travel_core_render_tour_widget_list( $query );

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sidebar markup.
	}

	/**
	 * Save widget settings.
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Old settings.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$instance             = $old_instance;
		$instance['title']    = sanitize_text_field( isset( $new_instance['title'] ) ? $new_instance['title'] : '' );
		$instance['category'] = absint( isset( $new_instance['category'] ) ? $new_instance['category'] : 0 );
		$instance['number']   = $this->normalize_number( isset( $new_instance['number'] ) ? $new_instance['number'] : 5 );

		return $instance;
	}

	/**
	 * Admin form.
	 *
	 * @param array $instance Widget instance.
	 */
	public function form( $instance ) {
		$title    = isset( $instance['title'] ) ? (string) $instance['title'] : __( 'Paket Tour', 'travel-core' );
		$category = isset( $instance['category'] ) ? absint( $instance['category'] ) : 0;
		$number   = $this->normalize_number( isset( $instance['number'] ) ? $instance['number'] : 5 );
		$terms    = get_terms(
			array(
				'taxonomy'   => 'tour-categories',
				'hide_empty' => false,
			)
		);
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Judul', 'travel-core' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'category' ) ); ?>"><?php esc_html_e( 'Kategori', 'travel-core' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'category' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'category' ) ); ?>">
				<option value="0" <?php selected( $category, 0 ); ?>><?php esc_html_e( 'Semua kategori', 'travel-core' ); ?></option>
				<?php if ( ! is_wp_error( $terms ) ) : ?>
					<?php foreach ( $terms as $term ) : ?>
						<option value="<?php echo esc_attr( (string) $term->term_id ); ?>" <?php selected( $category, (int) $term->term_id ); ?>><?php echo esc_html( $term->name ); ?></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>"><?php esc_html_e( 'Jumlah tour', 'travel-core' ); ?></label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number' ) ); ?>" type="number" min="1" max="10" step="1" value="<?php echo esc_attr( (string) $number ); ?>">
		</p>
		<?php
	}

	/**
	 * Clamp item count.
	 *
	 * @param mixed $value Raw value.
	 * @return int
	 */
	private function normalize_number( $value ) {
		return max( 1, min( 10, absint( $value ) ) );
	}
}

/**
 * Register classic widgets.
 */
function travel_core_register_classic_widgets() {
	register_widget( 'Travel_Core_Popular_Tours_Widget' );
	register_widget( 'Travel_Core_Tours_By_Category_Widget' );
}
add_action( 'widgets_init', 'travel_core_register_classic_widgets' );
