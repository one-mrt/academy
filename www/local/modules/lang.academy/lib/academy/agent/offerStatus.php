<?
namespace Lang\Academy\Agent;

use DateInterval;
use Bitrix\Main\Loader;
use Lang\Academy\Offer;
use Lang\Main\Iblock\Util as Data;
use Bitrix\Main\Type\DateTime;

use Bitrix\Main\ORM\Query\Join;
use Bitrix\Main\ORM\Query\Query;
use Bitrix\Main\ORM\Fields\Relations\Reference;

Loader::includeModule('lang.iblock');

final class OfferStatus
{
	private const string LANG_ORDER_OFFER = "LangOrderOffer";
	private const string LANG_SERVICE_ORDER = "LangServiceOrder";
	private const string IDLE_INTERVAL = "PT12H";

	public static function run(): ?string
	{
		$instance = new static();
		$result = $instance->runInternal();

		if ($result === false) {
			return null;
		}

		return __METHOD__ . '();';
	}

	private function runInternal(): bool
	{
		Data::getTableString(self::LANG_ORDER_OFFER)::query()
			->setSelect(['ID', 'ofr.VALUE', 'ORDER.order.VALUE'])
			->where('sel.VALUE', 'Y')
			->where('TIMESTAMP_X', '<=', DateTime::createFromPhp((new \DateTime())->sub(new \DateInterval(self::IDLE_INTERVAL))))
			->registerRuntimeField((new Reference('ORDER', Data::getTableString(self::LANG_SERVICE_ORDER), Join::on('this.ofr.VALUE', 'ref.ID')))
				->configureJoinType('inner'))
			->setLimit(50)
			->fetchCollection()
			->walk(static function ($offer): void {
				new Offer([
                    'type' => 'order',
                    'action' => 'confirm',
                    'value' => 'N',
                    'orderId' => $offer->get('ORDER')?->getOrder()?->getValue(),
                    'serviceId' => $offer?->getOfr()?->getValue(),
                    'offerId' => $offer->getId(),
                ]);
			});

		return true;
	}
}