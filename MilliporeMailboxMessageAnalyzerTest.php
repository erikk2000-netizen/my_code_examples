<?php


class MilliporeMailboxMessageAnalyzerTest extends AbstractMailboxMessageAnalyzerTestCase
{

	/**
	 * @before
	 */
	public function setUpTest()
	{
		$this->contentFieldName = 'AttachmentsContent';
		$this->analyzerClassName = 'MilliporeMailboxMessageAnalyzer';
		$this->singleContent = <<<TEXT
=== EMD-Millipore-Remit_20-JAN-25_25380507.pdf (begin) ===
89.59USD
Invoice Number	Date	Gross Amount	Discount Amount	Net Amount
Total Amount
REMITTANCE ADVICE
1 / 1
Your Bank Account
XXXX8623
Supplier Number
373418
Page
Payment Number
Payment Date
25380507
15-NOV-24
Address
Research Products International Corporation
410 N BUSINESS CTR DR
ACCT 9259002
MT. PROSPECT, IL 60056
United States
Email
dianna@rpicorp.com
Fax 847-6351177
EMD Millipore Corporation
PO Box 690536
Quincy, MA  02269
naapinquiries.emdmillipore@emdsharedservices.com
Phone : 800-637-7872
659580-00	09-OCT-24	921.25	89.50
=== EMD-Millipore-Remit_20-JAN-25_25380507.pdf (end) ===
TEXT;

		$this->singleExpected = array(
			'date' => '11/15/2024',
			'total' => 89.59,
			'order_numbers' => array('659580-00'),
			'dates' => array('10/09/2024'),
			'amounts' => array(89.50),
		);

		$this->multipleContent = <<<TEXT
=== EMD-Millipore-Remit_20-JAN-25_25380507.pdf (begin) ===
179.03USD
Invoice Number	Date	Gross Amount	Discount Amount	Net Amount
Total Amount
REMITTANCE ADVICE
1 / 1
Your Bank Account
XXXX8623
Supplier Number
373418
Page
Payment Number
Payment Date
25380507
14-NOV-24
Address
Research Products International Corporation
410 N BUSINESS CTR DR
ACCT 9259002
MT. PROSPECT, IL 60056
United States
Email
dianna@rpicorp.com
Fax 847-6351177
EMD Millipore Corporation
PO Box 690536
Quincy, MA  02269
naapinquiries.emdmillipore@emdsharedservices.com
Phone : 800-637-7872
659580-01	09-NOV-24	921.25	89.51
659580-02	09-DEC-24	1822.50	89.52
=== EMD-Millipore-Remit_20-JAN-25_25380507.pdf (end) ===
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
