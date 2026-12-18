<?php
/**
 * CSV header parsing tests.
 *
 * @package Really Simple CSV Importer
 */

class RS_CSV_Bom_Test extends \PHPUnit\Framework\TestCase {

	public function test_quoted_header_with_and_without_utf8_bom() {
		$reader = new RS_CSV_Helper();
		$file   = tempnam( sys_get_temp_dir(), 'rs-csv-' );

		try {
			foreach ( array( '', "\xEF\xBB\xBF" ) as $prefix ) {
				file_put_contents( $file, $prefix . '"post_title","custom,field"' . "\r\nTitle,value\r\n" );
				$handle = $reader->fopen( $file );
				try {
					$importer = new stdClass();
					$reader->parse_columns( $importer, $reader->fgetcsv( $handle ) );
					$this->assertSame( array( 'post_title', 'custom,field' ), $importer->column_keys );
					$row = $reader->fgetcsv( $handle );
					$this->assertSame( 'Title', $reader->get_data( $importer, $row, 'post_title' ) );
				} finally {
					$reader->fclose( $handle );
				}
			}
		} finally {
			unlink( $file );
		}
	}
}
