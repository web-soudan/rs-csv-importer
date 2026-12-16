<?php
/**
 * Tests for the CSV reader.
 *
 * @package Really Simple CSV Importer
 */

class RS_CSV_Helper_Test extends \PHPUnit\Framework\TestCase {

	public function test_read_quoted_fields_and_next_record() {
		$reader = new RS_CSV_Helper();
		$stream = fopen( 'php://memory', 'w+' );
		fwrite( $stream, '"A,B","say \"hello\"","two ""quotes""","line' . "\n" . 'break"' . "\r\nnext,row\r\n" );
		rewind( $stream );

		try {
			$this->assertSame(
				array( 'A,B', 'say \"hello\"', 'two "quotes"', "line\nbreak" ),
				$reader->fgetcsv( $stream )
			);
			$this->assertSame( array( 'next', 'row' ), $reader->fgetcsv( $stream ) );
			$this->assertFalse( $reader->fgetcsv( $stream ) );
		} finally {
			fclose( $stream );
		}
	}
}
