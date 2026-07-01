<?php


class FisherCanadaMailboxMessageAnalyzerTest extends AbstractMailboxMessageAnalyzerTestCase
{

	/**
	 * @before
	 */
	public function setUpTest()
	{
		$this->contentFieldName = 'PlainTextBody';
		$this->analyzerClassName = 'FisherCanadaMailboxMessageAnalyzer';
		$this->singleContent = <<<TEXT
DIRECT DEPOSIT NOTIFICATION - PAYMENT RECEIPT ADVICE

CONTACT: AP SPECIALIST
PHONE #: (613) 226-8874
EMAIL ADDRESS: apvendor.ca@thermofisher.com
PAYOR: FISHER SCIENTIFIC COMPANY

THE FOLLOWING PAYMENT HAS BEEN REMITTED:

VENDOR NAME:        RESEARCH PRODUCTS
VENDOR NUMBER:      87664
PAYMENT MM/DD/YYYY: 01/08/2025
PAYMENT CURRENCY:   USD

INV DATE   INVOICE#                INV AMT    DISC AMT       AMT PAID
11/22/2024 667690-01                $64.26        $.00         $64.26
01/08/2025 TOTAL                 $1,090.05        $.00      $1,090.05

www.thermofisher.com

The world leader in serving science.

WORLDWIDE CONFIDENTIALITY NOTE - Dissemination, distribution or copying
of this email or the information herein by anyone other than the intended
recipient, or an employee or agent of a system responsible for delivering
the message to the intended recipient, is prohibited.  If you are not the
intended recipient, please inform the sender and delete all copies.
TEXT;

		$this->singleExpected = array(
			'date' => '01/08/2025',
			'total' => 1090.05,
			'order_numbers' => array('667690-01'),
			'dates' => array('11/22/2024'),
			'amounts' => array(64.26),
		);

		$this->multipleContent = <<<TEXT
DIRECT DEPOSIT NOTIFICATION - PAYMENT RECEIPT ADVICE

CONTACT: AP SPECIALIST
PHONE #: (613) 226-8874
EMAIL ADDRESS: apvendor.ca@thermofisher.com
PAYOR: FISHER SCIENTIFIC COMPANY

THE FOLLOWING PAYMENT HAS BEEN REMITTED:

VENDOR NAME:        RESEARCH PRODUCTS
VENDOR NUMBER:      87664
PAYMENT MM/DD/YYYY: 01/07/2025
PAYMENT CURRENCY:   USD

INV DATE   INVOICE#                INV AMT    DISC AMT       AMT PAID
11/23/2024 667691-00               $865.14        $.00        $865.14
11/24/2024 667691-01               $160.65        $.00        $160.65
01/07/2025 TOTAL                 $1,090.05        $.00      $191.05

www.thermofisher.com

The world leader in serving science.

WORLDWIDE CONFIDENTIALITY NOTE - Dissemination, distribution or copying
of this email or the information herein by anyone other than the intended
recipient, or an employee or agent of a system responsible for delivering
the message to the intended recipient, is prohibited.  If you are not the
intended recipient, please inform the sender and delete all copies.
TEXT;

		$this->multipleExpected = array(
			'date' => '01/07/2025',
			'total' => 191.05,
			'order_numbers' => array('667691-00', '667691-01'),
			'dates' => array('11/23/2024', '11/24/2024'),
			'amounts' => array(865.14, 160.65),
		);

		parent::setUpTest();
	}

}
