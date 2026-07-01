<?php


class ZagenoMailboxMessageAnalyzerTest extends AbstractMailboxMessageAnalyzerTestCase
{

	/**
	 * @before
	 */
	public function setUpTest()
	{
		$this->contentFieldName = 'AttachmentsContent';
		$this->analyzerClassName = 'ZagenoMailboxMessageAnalyzer';
		$this->singleContent = <<<TEXT
=== 144.pdf ===
ZAGENO, Inc.
625
Massachusetts
Avenue
2nd Floor
Cambridge MA 02139
United States
Vendor Payment
#00002897/144
11/15/2024
1 of 1
Pay To AMOUNT
Research Products International Corp.
410 E Business Center Drive,
Mount Prospect IL 60056
United States $89.59
Date Type Ref No. Orig. Amt. Amt. Due Disc. Taken Payment
10/09/2024
Bill 659580-00 $189.50 $289.50 $89.50
  Amount	$89.59
TEXT;

		$this->singleExpected = array(
			'date' => '11/15/2024',
			'total' => 89.59,
			'order_numbers' => array('659580-00'),
			'dates' => array('10/09/2024'),
			'amounts' => array(89.50),
		);

		$this->multipleContent = <<<TEXT
=== 144.pdf ===
ZAGENO, Inc.
625
Massachusetts
Avenue
2nd Floor
Cambridge MA 02139
United States
Vendor Payment
#00002897/144
11/14/2024
1 of 1
Pay To AMOUNT
Research Products International Corp.
410 E Business Center Drive,
Mount Prospect IL 60056
United States $89.59
Date Type Ref No. Orig. Amt. Amt. Due Disc. Taken Payment
11/09/2024
Bill 659580-01 $189.50 $289.50 $89.51
12/09/2024
Bill 659580-02 $189.50 $289.50 $89.52
  Amount	$179.03
TEXT;

		$this->multipleExpected = array(
			'date' => '11/14/2024',
			'total' => 179.03,
			'order_numbers' => array('659580-01', '659580-02'),
			'dates' => array('11/09/2024', '12/09/2024'),
			'amounts' => array(89.51, 89.52),
		);

		parent::setUpTest();
	}

}
