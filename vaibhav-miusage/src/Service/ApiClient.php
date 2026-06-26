<?php
/**
 * Remote API client for the Miusage challenge endpoint.
 *
 * @package Vaibhav\Miusage
 */

declare(strict_types=1);

namespace Vaibhav\Miusage\Service;

use WP_Error;

/**
 * Fetches and validates data from the remote Miusage API.
 */
final class ApiClient {

	/**
	 * Remote API endpoint URL.
	 */
	public const REMOTE_URL = 'https://miusage.com/v1/challenge/1/';

	/**
	 * Expected row field keys mapped to sanitized identifiers.
	 */
	public const ROW_FIELDS = array(
		'id'    => 'id',
		'fname' => 'fname',
		'lname' => 'lname',
		'email' => 'email',
		'date'  => 'date',
	);

	/**
	 * Fetch data from the remote API.
	 *
	 * @return array<string, mixed>|WP_Error
	 */
	public function fetch() {
		$response = wp_remote_get(
			self::REMOTE_URL,
			array(
				'timeout' => 15,
				'headers' => array(
					'Accept' => 'application/json',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return new WP_Error(
				'vaibhav_miusage_remote_request_failed',
				__( 'Unable to connect to the Miusage API.', 'vaibhav-miusage' ),
				array( 'status' => 500 )
			);
		}

		$status_code = wp_remote_retrieve_response_code( $response );

		if ( 200 !== (int) $status_code ) {
			return new WP_Error(
				'vaibhav_miusage_remote_invalid_status',
				__( 'The Miusage API returned an unexpected response.', 'vaibhav-miusage' ),
				array( 'status' => (int) $status_code )
			);
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( ! is_array( $data ) ) {
			return new WP_Error(
				'vaibhav_miusage_remote_invalid_json',
				__( 'The Miusage API returned invalid JSON.', 'vaibhav-miusage' ),
				array( 'status' => 500 )
			);
		}

		return $this->sanitize_response( $data );
	}

	/**
	 * Sanitize and validate the API response structure.
	 *
	 * @param array<string, mixed> $data Raw decoded response.
	 * @return array<string, mixed>|WP_Error
	 */
	private function sanitize_response( array $data ) {
		if ( empty( $data['title'] ) || ! is_string( $data['title'] ) ) {
			return new WP_Error(
				'vaibhav_miusage_invalid_title',
				__( 'The Miusage API response is missing a valid title.', 'vaibhav-miusage' ),
				array( 'status' => 500 )
			);
		}

		if ( empty( $data['data'] ) || ! is_array( $data['data'] ) ) {
			return new WP_Error(
				'vaibhav_miusage_invalid_data',
				__( 'The Miusage API response is missing table data.', 'vaibhav-miusage' ),
				array( 'status' => 500 )
			);
		}

		$headers = $data['data']['headers'] ?? null;
		$rows    = $data['data']['rows'] ?? null;

		if ( ! is_array( $headers ) || ! is_array( $rows ) ) {
			return new WP_Error(
				'vaibhav_miusage_invalid_table',
				__( 'The Miusage API response has an invalid table structure.', 'vaibhav-miusage' ),
				array( 'status' => 500 )
			);
		}

		$sanitized_headers = array();

		foreach ( $headers as $header ) {
			if ( ! is_scalar( $header ) ) {
				continue;
			}

			$sanitized_headers[] = sanitize_text_field( (string) $header );
		}

		$sanitized_rows = array();

		foreach ( $rows as $row_key => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$sanitized_row = array();

			foreach ( self::ROW_FIELDS as $field ) {
				if ( ! array_key_exists( $field, $row ) ) {
					continue;
				}

				$value = $row[ $field ];

				if ( 'email' === $field ) {
					$sanitized_row[ $field ] = sanitize_email( (string) $value );
				} elseif ( 'date' === $field ) {
					$sanitized_row[ $field ] = absint( $value );
				} elseif ( 'id' === $field ) {
					$sanitized_row[ $field ] = absint( $value );
				} else {
					$sanitized_row[ $field ] = sanitize_text_field( (string) $value );
				}
			}

			if ( ! empty( $sanitized_row ) ) {
				$sanitized_rows[ sanitize_key( (string) $row_key ) ] = $sanitized_row;
			}
		}

		return array(
			'title' => sanitize_text_field( $data['title'] ),
			'data'  => array(
				'headers' => $sanitized_headers,
				'rows'    => $sanitized_rows,
				'columns' => self::get_column_map(),
			),
		);
	}

	/**
	 * Map display headers to row field keys.
	 *
	 * @return array<string, string>
	 */
	public static function get_column_map(): array {
		return array(
			'ID'         => 'id',
			'First Name' => 'fname',
			'Last Name'  => 'lname',
			'Email'      => 'email',
			'Date'       => 'date',
		);
	}
}
