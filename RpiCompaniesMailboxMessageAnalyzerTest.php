<?php


class RpiCompaniesMailboxMessageAnalyzerTest extends AbstractMailboxMessageAnalyzerTestCase
{

	/**
	 * @before
	 */
	public function setUpTest()
	{
		$this->contentFieldName = 'AttachmentsContent';
		$this->analyzerClassName = 'RpiCompaniesMailboxMessageAnalyzer';
		$this->singleContent = <<<TEXT
=== voucher_data.json (begin) ===
{"Fields":{"RemitDate":1736402400,"RemitAmount":3348.51},"Remits":[{"RemitDate":1733724000,"OrderNumber":"667105-00","RemitAmount":3400}]}
=== voucher_data.json (end) ===
TEXT;

		$this->singleExpected = array(
			'date' => '01/09/2025',
			'total' => 3348.51,
			'order_numbers' => array('667105-00'),
			'dates' => array('12/09/2024'),
			'amounts' => array(3400.00),
		);

		$this->multipleContent = <<<TEXT
=== voucher_data.json (begin) ===
{"Fields":{"RemitDate":1736661600,"RemitAmount":16348.51},"Remits":[{"RemitDate":1733378400,"OrderNumber":"667737-01","RemitAmount":101.6},{"RemitDate":1733292000,"OrderNumber":"666498-00","RemitAmount":1766.91}]}
=== voucher_data.json (end) ===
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
