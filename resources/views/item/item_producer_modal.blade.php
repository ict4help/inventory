<!-- Modal -->
<div class="modal fade" id="producerModal" tabindex="-1" aria-labelledby="producerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="producerModalLabel">{{ __('general.Producer') }} | {{ __('general.Create') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form enctype="multipart/form-data" method="POST" action="{{ route('itemProducer.store') }}">
        @csrf
            
        <div class="text-start">
            <div class="col-sm-12 col-md-12 text-center mb-2">{{ __('general.Company') }} {{ __('general.Details') }}<hr>
                <div class="border p-2 align-items-start">
                    <div class="row">
                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="companyName">{{ __('general.Name') }}</label>
                            <input type="text" name="name" id="companyName" class="form-control" aria-label="companyName" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="vatNr">{{ __('general.VAT_Number') }}</label>
                            <input type="text" name="vatnr" id="vatNr" class="form-control" aria-label="vatNr" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="cuiNr">{{ __('general.CUI_Number') }}</label>
                            <input type="text" name="cuinr" id="cuiNr" class="form-control" aria-label="cuiNr" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="cifNr">{{ __('general.CIF_Number') }}</label>
                            <input type="text" name="cifnr" id="cifNr" class="form-control" aria-label="cifNr" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="phoneNumber">{{ __('general.Phone_Number') }}</label>
                            <input type="text" name="phonenumber" id="phoneNumber" class="form-control" aria-label="phoneNumber" required>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="companyCountry">{{ __('general.Country') }}</label>
                            <input type="text" name="country" id="companyCountry" class="form-control" aria-label="companyCountry" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="countyName">{{ __('general.County/Area') }}</label>
                            <input type="text" name="county" id="countyName" class="form-control" aria-label="countyName" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="cityName">{{ __('general.City') }}</label>
                            <input type="text" name="city" id="cityName" class="form-control" aria-label="cityName" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="zipNumber">{{ __('general.ZIP') }}</label>
                            <input type="text" name="zip" id="zipNumber" class="form-control" aria-label="zipNumber" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="emailCompany">{{ __('general.Email') }}</label>
                            <input type="text" name="email" id="emailCompany" class="form-control" aria-label="emailCompany" required>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="addressName">{{ __('general.Address') }}</label>
                            <input type="text" name="address" id="addressName" class="form-control" aria-label="addressName" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="bankName">{{ __('general.Bank_Name') }}</label>
                            <input type="text" name="bank_name" id="bankName" class="form-control" aria-label="bankName" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="bankAccount">{{ __('general.Bank_Account') }}</label>
                            <input type="text" name="bank_account" id="bankAccount" class="form-control" aria-label="bankAccount" required>
                        </div>

                        <div class="col-sm-12 col-md-12 mb-4">
                            <label class="input-group mb-1" for="webSite">{{ __('general.Website') }}</label>
                            <input type="text" name="website" id="webSite" class="form-control" aria-label="webSite" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="defaultCurrency">{{ __('general.Curency') }}</label>
                            <input type="text" name="default_currency" id="defaultCurrency" class="form-control" aria-label="defaultCurrency" placeholder="EUR, USD..." required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="statuscompany">{{ __('general.Status') }}</label>
                            <select class="form-select" name="status" id="statuscompany" aria-label="statuscompany" required>
                                <option value="Active">{{ __('general.Active') }}</option>
                                <option value="Inactive">{{ __('general.Inactive') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-12 text-center">{{ __('general.Company') }} {{ __('general.Notes') }}<hr>
                <div class="border p-2 align-items-start mb-2">
                    <div class="row">
                        <div class="col-sm-12 mb-2">
                            <label class="input-group mb-1" for="companyNote">{{ __('general.Notes') }}</label>
                            <textarea type="textarea" name="company_note" id="companyNote" class="form-control" aria-label="companyNote" required rows="7"></textarea>
                        </div>

                        <div class="col-sm-12 mb-2">
                            <label class="input-group mb-1" for="companyTerm">{{ __('general.Terms') }}</label>
                            <textarea type="textarea" name="company_term" id="companyTerm" class="form-control" aria-label="companyTerm" required rows="7"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div><hr>

                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">

        </form>
      </div>
    </div>
  </div>
</div>
