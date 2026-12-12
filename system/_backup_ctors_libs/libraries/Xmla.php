<?php
/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/
class Xmla{

	private $_response;
	private $_qformat;
	private $_request;
	private $_exec;
	private $_ch;

	public $catalog;
	public $provider;
	public $usr;
	public $pwd;
	public $mdx;

	public function Xmla(){
		$this->_exec=false;
		$this->_qformat='Tabular';
		$CI =& get_instance();
		$CI->config->load('xmlarequest', true);

		$this->catalog  = $CI->config->item('catalog' , 'xmlarequest');
		$this->usr      = $CI->config->item('username', 'xmlarequest');
		$this->pwd      = $CI->config->item('password', 'xmlarequest');
		$this->provider = $CI->config->item('provider', 'xmlarequest');
	}

	public function setQueryFormat($qformat){
		if(in_array($qformat, array('Tabular', 'Multidimensional'))){
			$this->_qformat = $qformat;
			return true;
		}
		return false;
	}

	public function getQueryFormat($qformat){
		return $this->_qformat = $qformat;
	}

	public function query($Q){
		$this->_request ='<Envelope xmlns="http://schemas.xmlsoap.org/soap/envelope/">
		<Body>
			<Execute xmlns="urn:schemas-microsoft-com:xml-analysis">
				<Command>
					<Statement><![CDATA['.$Q.']]></Statement>
				</Command>
				<Properties>
					<PropertyList>
						<Catalog>'.$this->catalog.'</Catalog>
						<Format>'.$this->_qformat.'</Format>
						<Content>Data</Content>
					</PropertyList>
				</Properties>
			</Execute>
		</Body>
		</Envelope>';
		$this->mdx = $Q;
		$this->_exec=$this->execute();
	}

	public function last_query(){
		return $this->mdx;
	}

	public function execute(){
		$this->_ch = curl_init();
		curl_setopt($this->_ch, CURLOPT_URL           , $this->provider);
		curl_setopt($this->_ch, CURLOPT_POSTFIELDS    , $this->_request);
		curl_setopt($this->_ch, CURLOPT_USERPWD       , $this->usr.':'.$this->pwd);
		curl_setopt($this->_ch, CURLOPT_HTTPAUTH      , CURLAUTH_BASIC);
		curl_setopt($this->_ch, CURLOPT_HTTPHEADER    , array('Content-Type: text/xml'));
		curl_setopt($this->_ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($this->_ch, CURLOPT_CONNECTTIMEOUT, 600);
		$this->_response = curl_exec($this->_ch);

		if($this->_response !== false){
			return true;
		}else{
			return false;
		}
	}

	public function getRawResponse(){
		if(!$this->_exec){
			$this->execute();
		}
		return $this->_response;
	}

	private function _cleantag($str){
		$str = str_replace(array('_x005b_', '_x005d_','_x0020_'), array('','','_'), $str);
		$str = str_ireplace('.member_caption', '', $str);
		return $str;
	}

	public function result_array(){
		if(!$this->_exec){
			$this->execute();
		}

		$rt = array();
		if(!empty($this->_response)){
			try{
				$xmlobj = simplexml_load_string($this->_response);
				$xmlobj->registerXPathNamespace('md', 'urn:schemas-microsoft-com:xml-analysis:rowset');
				$_res = $xmlobj->xpath('//md:row');
				foreach($_res as $id=>$_row){
					foreach($_row->children() as $_id=>$val){
						$_id = strtolower($this->_cleantag($_id));
						$rt[$id][$_id] = (string) $val[0];
					}
				}
				curl_close($this->_ch);
			}catch(Exception $e){

			}
		}
		return $rt;
	}
}
