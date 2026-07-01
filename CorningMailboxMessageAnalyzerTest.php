<?php


class CorningMailboxMessageAnalyzerTest extends AbstractMailboxMessageAnalyzerTestCase
{

	/**
	 * @before
	 */
	public function setUpTest()
	{
		$this->contentFieldName = 'AttachmentsContent';
		$this->analyzerClassName = 'CorningMailboxMessageAnalyzer';
		$this->singleContent = <<<TEXT
=== 0000160588_0000906022_eft_1.pdf (begin) ===
Electronic Payment Notification
From	: Corning Incorporated	Payment Date: 15-NOV-2024
  HP-AB-02	Ref Number  : 0000906022
  Corning, NY 14831	Run DTTM    : 02-05-2025, 12:03:39
Payment To	: RESEARCH PRODUCTS INT'L CORP
Address 1	: 410 N BUSINESS CENTER DRIVE
Address 2	:  
Address 3	:  
City, State, Zip : MOUNT PROSPECT, IL,60056
Bank	: CORNERSTONE NATIONAL BANK
The following amounts have been deposited into your account at the above bank.
If you have any questions, Please call Corning Accounts Payable at (607) 248-1200
Invoice #  Inv Date       Gross Amt      Disc Amt      Paid Amt Cur Voucher ID Additional Payment Messages:
659580-00 09-OCT-2024	57.86	0.00	89.50 USD 09405201 
----------- --------------- --------------- ---------------
Totals:
301.23	0.00	89.59
=== 0000160588_0000906022_eft_1.pdf (end) ===
TEXT;

		$this->singleExpected = array(
			'date' => '11/15/2024',
			'total' => 89.59,
			'order_numbers' => array('659580-00'),
			'dates' => array('10/09/2024'),
			'amounts' => array(89.50),
		);

		$this->multipleContent = <<<TEXT
=== 0000160588_0000906022_eft_1.pdf (begin) ===
Electronic Payment Notification
From	: Corning Incorporated	Payment Date: 14-NOV-2024
  HP-AB-02	Ref Number  : 0000906022
  Corning, NY 14831	Run DTTM    : 02-05-2025, 12:03:39
Payment To	: RESEARCH PRODUCTS INT'L CORP
Address 1	: 410 N BUSINESS CENTER DRIVE
Address 2	:  
Address 3	:  
City, State, Zip : MOUNT PROSPECT, IL,60056
Bank	: CORNERSTONE NATIONAL BANK
The following amounts have been deposited into your account at the above bank.
If you have any questions, Please call Corning Accounts Payable at (607) 248-1200
Invoice #  Inv Date       Gross Amt      Disc Amt      Paid Amt Cur Voucher ID Additional Payment Messages:
659580-01 09-NOV-2024	57.86	0.00	89.51 USD 09405201 
659580-02 09-DEC-2024	40.12	0.00	89.52 USD 09405202 
----------- --------------- --------------- ---------------
Totals:
301.23	0.00	179.03
=== 0000160588_0000906022_eft_1.pdf (end) ===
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
