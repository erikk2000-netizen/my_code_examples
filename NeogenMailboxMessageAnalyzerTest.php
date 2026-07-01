<?php


class NeogenMailboxMessageAnalyzerTest extends AbstractMailboxMessageAnalyzerTestCase
{

	/**
	 * @before
	 */
	public function setUpTest()
	{
		$this->contentFieldName = 'AttachmentsContent';
		$this->analyzerClassName = 'NeogenMailboxMessageAnalyzer';
		$this->singleContent = <<<TEXT
=== NeoGen-Payment Advice Note from 01-09-2025.PDF ===
DIRECT DEPOSIT
620 Lesher Place, Lansing, MI, USA 48912 
Phone: +1 517-372-9200
RPI INTERNATIONAL
410 N BUSINESS CENTER DR
MT  PROSPECT IL 60056
Payment advice
Deposit Date : Jan 9, 2025
Deposit amount : 3,348.51  USD
Account Number : 0010003126
Invoice Number Invoice Date Voucher No Discount Amount Net Amount
667105-00 Dec 9, 2024100051056231302025001	0.00  USD 3,400.00  USD
  RPI INTERNATIONAL
0.00  USD
Total Discount Amount   Total Net Amount
3,348.51  USD
   **** DIRECT DEPOSIT STATEMENT**** 
Jan 9, 2025
RPI INTERNATIONAL
410 N BUSINESS CENTER DR
MT  PROSPECT IL 60056
0010003126
Vendor Number
**NON-NEGOTIABLE**
Deposit Amount
Deposit Date	3,348.51 USD
TEXT;

		$this->singleExpected = array(
			'date' => '01/09/2025',
			'total' => 3348.51,
			'order_numbers' => array('667105-00'),
			'dates' => array('12/09/2024'),
			'amounts' => array(3400.00),
		);

		$this->multipleContent = <<<TEXT
=== NeoGen-Payment Advice Note from 01-09-2025.PDF ===
DIRECT DEPOSIT
620 Lesher Place, Lansing, MI, USA 48912 
Phone: +1 517-372-9200
RPI INTERNATIONAL
410 N BUSINESS CENTER DR
MT  PROSPECT IL 60056
Payment advice
Deposit Date : Jan 12, 2025
Deposit amount : 16,348.51  USD
Account Number : 0010003126
Invoice Number Invoice Date Voucher No Discount Amount Net Amount
667737-01 Dec 5, 2024100051056233772025001	0.00  USD 101.60  USD
666498-00 Dec 4, 2024100051056233792025001	0.00  USD 1,766.91  USD
  RPI INTERNATIONAL
0.00  USD
Total Discount Amount   Total Net Amount
16,348.51  USD
   **** DIRECT DEPOSIT STATEMENT**** 
Jan 12, 2025
RPI INTERNATIONAL
410 N BUSINESS CENTER DR
MT  PROSPECT IL 60056
0010003126
Vendor Number
**NON-NEGOTIABLE**
Deposit Amount
Deposit Date	16,348.51 USD
TEXT;

		$this->multipleExpected = array(
			'date' => '01/12/2025',
			'total' => 16348.51,
			'order_numbers' => array('667737-01', '666498-00'),
			'dates' => array('12/05/2024', '12/04/2024'),
			'amounts' => array(101.60, 1766.91),
		);

		parent::setUpTest();
	}

}
