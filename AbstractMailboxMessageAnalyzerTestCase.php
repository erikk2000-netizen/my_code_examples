<?php


abstract class AbstractMailboxMessageAnalyzerTestCase extends AbstractTestCase
{

	/**
	 * Analyzer.
	 *
	 * @var AbstractMailboxMessageAnalyzer
	 */
	protected $analyzer;

	/**
	 * Mailbox message.
	 *
	 * @var kDBItem
	 */
	protected $mailboxMessage;

	/**
	 * Analyzer class name.
	 *
	 * @var string
	 */
	protected $analyzerClassName;

	/**
	 * Content field name.
	 *
	 * @var string
	 */
	protected $contentFieldName;

	/**
	 * Single content.
	 *
	 * @var string
	 */
	protected $singleContent;

	/**
	 * Single expected.
	 *
	 * @var array
	 */
	protected $singleExpected;

	/**
	 * Multiple content.
	 *
	 * @var string
	 */
	protected $multipleContent;

	/**
	 * Multiple expected.
	 *
	 * @var array
	 */
	protected $multipleExpected;

	/**
	 * @before
	 */
	public function setUpTest()
	{
		$this->analyzer =& $this->Application->recallObject($this->analyzerClassName);
		$this->mailboxMessage =& $this->Application->recallObject(
			'mailbox-message',
			null,
			array('skip_autoload' => true)
		);
	}

	public function testAnalyzeSingle()
	{
		$this->mailboxMessage->SetDBField($this->contentFieldName, $this->singleContent);

		$remit_data = $this->analyzer->analyze($this->mailboxMessage);

		$this->assertIsArray(
			$remit_data,
			'Wrong analyzer result type (must be array)'
		);

		return array('actual' => $remit_data, 'expected' => $this->singleExpected);
	}

	public function testAnalyzeMultiple()
	{
		$this->mailboxMessage->SetDBField($this->contentFieldName, $this->multipleContent);

		$remit_data = $this->analyzer->analyze($this->mailboxMessage);

		$this->assertIsArray(
			$remit_data,
			'Wrong analyzer result type (must be array)'
		);

		return array('actual' => $remit_data, 'expected' => $this->multipleExpected);
	}

	/**
	 * @depends testAnalyzeSingle
	 */
	public function testRemitsCountSingle(array $remit_data)
	{
		$this->assertRemitCount($remit_data);

		return $remit_data;
	}

	/**
	 * @depends testAnalyzeMultiple
	 */
	public function testRemitsCountMultiple(array $remit_data)
	{
		$this->assertRemitCount($remit_data);

		return $remit_data;
	}

	protected function assertRemitCount(array $remit_data)
	{
		$expected_count = count($remit_data['expected']['dates']);

		$this->assertCount(
			$expected_count,
			$remit_data['actual']['Remits'],
			'Existing remit data not found (' . $expected_count . ' element array expected)'
		);
	}

	/**
	 * @depends testRemitsCountSingle
	 */
	public function testRemitDataSingle(array $test_data)
	{
		$this->assertRemitData($test_data);
	}

	/**
	 * @depends testRemitsCountMultiple
	 */
	public function testRemitDataMultiple(array $test_data)
	{
		$this->assertRemitData($test_data);
	}

	protected function assertRemitData(array $test_data)
	{
		$actual = $test_data['actual'];
		$expected = $test_data['expected'];

		$this->assertIsArray(
			$actual['Remits'],
			'Missing "Remits" section in the analyzer result'
		);

		$this->assertIsArray(
			$actual['Fields'],
			'Missing "Fields" section in the analyzer result'
		);

		$this->assertEquals(
			$expected['date'],
			date('m/d/Y', $actual['Fields']['RemitDate']),
			'Remit date ' . $expected['date'] . ' not detected'
		);

		$this->assertEquals(
			$expected['total'],
			$actual['Fields']['RemitAmount'],
			'Remit total amount ' . $expected['total'] . ' not detected'
		);

		foreach ( $actual['Remits'] as $row_index => $remit_row ) {
			$this->assertEquals(
				$expected['order_numbers'][$row_index],
				$remit_row['OrderNumber'],
				'Order number ' . $expected['order_numbers'][$row_index] . ' not detected'
			);
			$this->assertEquals(
				$expected['dates'][$row_index],
				date('m/d/Y', $remit_row['RemitDate']),
				'Remit date ' . $expected['dates'][$row_index] . ' not detected'
			);
			$this->assertEquals(
				$expected['amounts'][$row_index],
				$remit_row['RemitAmount'],
				'Remit amount ' . $expected['amounts'][$row_index] . ' not detected'
			);
		}
	}

}
