<?php


class MineralTreeMailboxMessageAnalyzerTest extends AbstractMailboxMessageAnalyzerTestCase
{

	/**
	 * @before
	 */
	public function setUpTest()
	{
		$this->contentFieldName = 'PlainTextBody';
		$this->analyzerClassName = 'MineralTreeMailboxMessageAnalyzer';
		$this->singleContent = <<<TEXT
From: donotreply@mineraltree.com <donotreply@mineraltree.com> 
Sent: Wednesday, October 30, 2024 4:19 PM
To: dianna@rpicorp.com
Subject: [EXTERNAL] Account remittance detail for your payment

 

Remittance Detail 
Your payment from Quartzy has been processed. 
An ACH payment is on its way from Quartzy. You should expect the payment by 11/04/24.
ACH payments will post directly to your bank account.
Please use the enclosed remittance information to apply the payment correctly. 
Please reach out to our team at ap@quartzy.com to sign up for payments via credit card. 
PAYEE: Research Products International Corporation 2351 
DATE TYPE INVOICE NO. MEMO INVOICE AMOUNT DISCOUNT APPLIED AMOUNT DUE PAYMENT AMOUNT 
09/06/24 Bill 652754-00 2351 192.50 0.00 0.00 192.50 
ACH Amount USD 3,037.76 
*Downloadable remittance detail is attached. 
Pay your invoices with Mineraltree 
Invoice-to-Pay solutions that work for buyers and sellers. To learn more Click here! 
TEXT;

		$this->singleExpected = array(
			'date' => '11/04/2024',
			'total' => 3037.76,
			'order_numbers' => array('652754-00'),
			'dates' => array('09/06/2024'),
			'amounts' => array(192.50),
		);

		$this->multipleContent = <<<TEXT
From: donotreply@mineraltree.com <donotreply@mineraltree.com> 
Sent: Friday, May 17, 2024 1:27 PM
To: dianna@rpicorp.com
Subject: [EXTERNAL] Account remittance detail for your payment

 

Remittance Detail 
Your payment from Quartzy has been processed. 
An ACH payment is on its way from Quartzy. You should expect the payment by 05/22/24.
ACH payments will post directly to your bank account.
Please use the enclosed remittance information to apply the payment correctly. 
Please reach out to our team at ap@quartzy.com to sign up for payments via credit card. 
PAYEE: Research Products International Corporation 2351 
DATE TYPE INVOICE NO. MEMO INVOICE AMOUNT DISCOUNT APPLIED AMOUNT DUE PAYMENT AMOUNT 
04/02/24 Bill 624150-00 2351 143.00 0.00 0.00 143.00 
04/02/24 Bill 623227-00 2351 189.42 0.00 0.00 189.42 
ACH Amount USD 1,655.06 
*Downloadable remittance detail is attached. 
Pay your invoices with Mineraltree 
Invoice-to-Pay solutions that work for buyers and sellers. To learn more Click here! 
TEXT;

		$this->multipleExpected = array(
			'date' => '05/22/2024',
			'total' => 1655.06,
			'order_numbers' => array('624150-00', '623227-00'),
			'dates' => array('04/02/2024', '04/02/2024'),
			'amounts' => array(143.00, 189.42),
		);

		parent::setUpTest();
	}

}
