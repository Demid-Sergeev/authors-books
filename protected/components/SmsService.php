<?php

require_once Yii::getPathOfAlias('application.vendor') . '/smspilot.class.php';

/**
 * SmsService handles sending SMS notifications.
 */
class SmsService
{
	/**
	 * Sends SMS notifications to all subscribers of the given authors about a new book.
	 * @param string $bookTitle the title of the new book
	 * @param array $authorIds the IDs of the book's authors
	 */
	public function sendSubscribeMessage(string $bookTitle, array $authorIds): void
    {
		if (empty($authorIds)) {
			return;
		}

		$apiKey = Yii::app()->params['smsPilotApiKey'];
		$sms = new SMSPilot($apiKey);

		$offset = 0;
		$chunkSize = 100;
		$sentCount = 0;

		while (true) {
			$criteria = new CDbCriteria();
			$criteria->addInCondition('author_id', $authorIds);
			$criteria->limit = $chunkSize;
			$criteria->offset = $offset;
			$subscriptions = AuthorSubscribe::model()->with('author')->findAll($criteria);

			if (empty($subscriptions)) {
				break;
			}

			foreach ($subscriptions as $subscription) {
				$authorName = $subscription->author->last_name;
				$message = 'Новая книга "' . $bookTitle . '" от ' . $authorName . ' теперь досутпна!';
				$sms->send($subscription->phone, $message);
				$sentCount++;
			}

			if (count($subscriptions) < $chunkSize) {
				break;
			}

			$offset += $chunkSize;
		}

		Yii::log(
			'SmsService: sent ' . $sentCount . ' SMS messages for book "' . $bookTitle . '"',
			CLogger::LEVEL_INFO,
			'application.components.SmsService'
		);
	}
}